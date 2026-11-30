import 'package:flutter/material.dart';
import '../../../../core/network/api_client.dart';
import '../../../../core/services/service_locator.dart';

class HistoryPage extends StatefulWidget {
  const HistoryPage({super.key});

  @override
  State<HistoryPage> createState() => _HistoryPageState();
}

class _HistoryPageState extends State<HistoryPage> {
  bool _isLoading = true;
  String? _error;
  List<dynamic> _scans = [];

  @override
  void initState() {
    super.initState();
    _loadHistory();
  }

  Future<void> _loadHistory() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final response = await sl<ApiClient>().get('/scans');
      if (!mounted) return;

      if (response['success'] == true) {
        setState(() {
          _scans = response['data'] as List<dynamic>? ?? [];
          _isLoading = false;
        });
      } else {
        setState(() {
          _error = response['message']?.toString() ?? 'Gagal memuat riwayat';
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString();
          _isLoading = false;
        });
      }
    }
  }

  Future<void> _deleteScan(int id) async {
    try {
      final response = await sl<ApiClient>().delete('/scans/$id');
      if (response['success'] == true) {
        await _loadHistory();
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Riwayat scan dihapus'), backgroundColor: Colors.green),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal menghapus: $e')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Riwayat Scan'),
        actions: [
          IconButton(onPressed: _loadHistory, icon: const Icon(Icons.refresh)),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _loadHistory,
        child: _isLoading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? ListView(
                    children: [
                      Padding(
                        padding: const EdgeInsets.all(24),
                        child: Column(
                          children: [
                            const Icon(Icons.cloud_off, size: 64, color: Colors.grey),
                            const SizedBox(height: 12),
                            Text(_error!, textAlign: TextAlign.center),
                            const SizedBox(height: 16),
                            FilledButton(onPressed: _loadHistory, child: const Text('Coba Lagi')),
                          ],
                        ),
                      ),
                    ],
                  )
                : _scans.isEmpty
                    ? ListView(
                        children: const [
                          SizedBox(height: 120),
                          Icon(Icons.inbox, size: 72, color: Colors.grey),
                          SizedBox(height: 12),
                          Center(child: Text('Belum ada riwayat scan.', style: TextStyle(color: Colors.grey))),
                        ],
                      )
                    : ListView.builder(
                        padding: const EdgeInsets.all(16),
                        itemCount: _scans.length,
                        itemBuilder: (context, index) {
                          final scan = _scans[index] as Map<String, dynamic>;
                          final status = scan['analysis_status']?.toString() ?? 'pending';
                          final recommendation = scan['recommendation_type']?.toString() ?? '-';
                          final confidence = scan['confidence'];
                          final date = (scan['created_at']?.toString() ?? '').replaceFirst('T', ' ').split('.').first;

                          return Card(
                            margin: const EdgeInsets.only(bottom: 12),
                            child: ListTile(
                              leading: CircleAvatar(
                                backgroundColor: status == 'failed' ? Colors.red : Colors.green,
                                child: Icon(
                                  status == 'failed' ? Icons.error_outline : Icons.eco,
                                  color: Colors.white,
                                ),
                              ),
                              title: Text(scan['waste_name']?.toString() ?? 'Belum teridentifikasi'),
                              subtitle: Text(
                                '$recommendation${confidence != null ? ' · ${(double.tryParse(confidence.toString()) ?? 0) * 100 > 1 ? (double.tryParse(confidence.toString())! * 100).toStringAsFixed(0) : (double.tryParse(confidence.toString()) ?? 0) * 100}%' : ''}\n$date',
                              ),
                              isThreeLine: true,
                              trailing: PopupMenuButton<String>(
                                onSelected: (value) {
                                  if (value == 'delete') {
                                    _deleteScan(scan['id'] as int);
                                  }
                                },
                                itemBuilder: (context) => const [
                                  PopupMenuItem(value: 'delete', child: Text('Hapus')),
                                ],
                              ),
                              onTap: () => _showDetail(scan),
                            ),
                          );
                        },
                      ),
      ),
    );
  }

  void _showDetail(Map<String, dynamic> scan) {
    final isSimulated = scan['analysis_mode'] == 'simulation';
    final destinationLabel = scan['destination_label']?.toString();
    final destinationDescription = scan['destination_description']?.toString();
    final processing = scan['processing'] is Map
        ? Map<String, dynamic>.from(scan['processing'] as Map)
        : null;
    final steps = (processing?['steps'] as List?)
            ?.map((step) => step.toString())
            .toList() ??
        [];
    final warnings = (processing?['safety_warning'] as List?)
            ?.map((item) => item.toString())
            .toList() ??
        [];

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      builder: (context) {
        return DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.7,
          maxChildSize: 0.95,
          minChildSize: 0.5,
          builder: (context, scrollController) {
            return SingleChildScrollView(
              controller: scrollController,
              padding: const EdgeInsets.all(24),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const Icon(Icons.eco, size: 64, color: Colors.green),
                  const SizedBox(height: 12),
                  Text(
                    scan['waste_name']?.toString() ?? 'Belum teridentifikasi',
                    textAlign: TextAlign.center,
                    style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Status: ${scan['analysis_status']}${isSimulated ? ' · SIMULASI' : ''}',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: isSimulated ? Colors.orange : Colors.grey),
                  ),
                  if (destinationLabel != null) ...[
                    const SizedBox(height: 16),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.green.withValues(alpha: 0.08),
                        borderRadius: BorderRadius.circular(16),
                        border: Border.all(color: Colors.green.withValues(alpha: 0.3)),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            children: [
                              const Icon(Icons.place, color: Colors.green),
                              const SizedBox(width: 8),
                              const Text('Tujuan Pengolahan',
                                  style: TextStyle(color: Colors.grey)),
                            ],
                          ),
                          const SizedBox(height: 6),
                          Text(
                            destinationLabel,
                            style: const TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                                color: Color(0xFF2E7D32)),
                          ),
                          if (destinationDescription != null) ...[
                            const SizedBox(height: 6),
                            Text(destinationDescription),
                          ],
                        ],
                      ),
                    ),
                  ],
                  const SizedBox(height: 16),
                  _row('Kategori', scan['waste_category']?.toString() ?? '-'),
                  _row('Tipe', scan['waste_type']?.toString() ?? '-'),
                  _row(
                      'Rekomendasi',
                      destinationLabel ??
                          _recommendationLabel(
                              scan['recommendation_type']?.toString())),
                  _row('Confidence', scan['confidence']?.toString() ?? '-'),
                  if (steps.isNotEmpty) ...[
                    const SizedBox(height: 16),
                    const Text('Langkah Pengolahan',
                        style: TextStyle(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    ...steps.asMap().entries.map(
                          (entry) => Padding(
                            padding: const EdgeInsets.only(bottom: 6),
                            child: Row(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text('${entry.key + 1}. ',
                                    style: const TextStyle(
                                        fontWeight: FontWeight.bold)),
                                Expanded(child: Text(entry.value)),
                              ],
                            ),
                          ),
                        ),
                  ],
                  if (warnings.isNotEmpty) ...[
                    const SizedBox(height: 12),
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Colors.red.shade50,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('Perhatian',
                              style: TextStyle(
                                  color: Colors.red,
                                  fontWeight: FontWeight.bold)),
                          const SizedBox(height: 6),
                          ...warnings.map((item) => Padding(
                                padding: const EdgeInsets.only(bottom: 4),
                                child: Text('• $item',
                                    style:
                                        TextStyle(color: Colors.red.shade800)),
                              )),
                        ],
                      ),
                    ),
                  ],
                  const SizedBox(height: 24),
                  OutlinedButton(
                    onPressed: () => Navigator.pop(context),
                    child: const Text('Tutup'),
                  ),
                ],
              ),
            );
          },
        );
      },
    );
  }

  String _recommendationLabel(String? type) {
    return switch (type) {
      'fertilizer' => 'Kompos / Pupuk',
      'animal_feed' => 'Pakan Ternak',
      'recycling' => 'Daur Ulang',
      'not_suitable' => 'Tidak Disarankan',
      'other' => 'Pengolahan Alternatif',
      _ => '-',
    };
  }

  Widget _row(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(width: 110, child: Text(label, style: const TextStyle(color: Colors.grey))),
          Expanded(child: Text(value)),
        ],
      ),
    );
  }
}
