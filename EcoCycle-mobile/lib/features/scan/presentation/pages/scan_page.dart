import 'dart:io';
import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import '../../../../core/network/api_client.dart';
import '../../../../core/services/service_locator.dart';

class ScanPage extends StatefulWidget {
  const ScanPage({super.key});

  @override
  State<ScanPage> createState() => _ScanPageState();
}

class _ScanPageState extends State<ScanPage> {
  File? _selectedImage;
  final ImagePicker _picker = ImagePicker();
  bool _isAnalyzing = false;
  String _progressMessage = 'Mengunggah gambar...';

  Future<void> _pickImage(ImageSource source) async {
    try {
      final pickedFile = await _picker.pickImage(
        source: source,
        imageQuality: 85,
        maxWidth: 1600,
      );
      if (pickedFile != null && mounted) {
        setState(() {
          _selectedImage = File(pickedFile.path);
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal mengambil gambar: $e')),
        );
      }
    }
  }

  Future<void> _analyzeImage() async {
    final image = _selectedImage;
    if (image == null || _isAnalyzing) return;

    setState(() {
      _isAnalyzing = true;
      _progressMessage = 'Mengunggah gambar...';
    });

    try {
      final formData = FormData.fromMap({
        'image': await MultipartFile.fromFile(
          image.path,
          filename: image.path.split(Platform.pathSeparator).last,
        ),
      });

      final response = await sl<ApiClient>().post('/scans', data: formData);

      if (response['success'] != true) {
        throw Exception(response['message'] ?? 'Gagal mengunggah gambar');
      }

      final data = response['data'] as Map<String, dynamic>;
      final scanId = data['id'] as int;
      var scan = data;
      var attempts = 0;

      while (mounted &&
          attempts < 45 &&
          !['completed', 'failed'].contains(scan['analysis_status'])) {
        setState(() => _progressMessage = 'Menganalisis sampah...');
        await Future.delayed(const Duration(seconds: 2));
        attempts++;

        final detail = await sl<ApiClient>().get('/scans/$scanId');
        if (detail['success'] == true) {
          scan = detail['data'] as Map<String, dynamic>;
        }
      }

      if (!mounted) return;

      if (scan['analysis_status'] == 'failed') {
        final error = (scan['analysis_result'] as Map?)?['error']?.toString();
        throw Exception(error ?? 'Analisis gagal. Silakan coba lagi.');
      }

      if (scan['analysis_status'] != 'completed') {
        throw Exception('Analisis masih diproses. Cek kembali di menu Riwayat.');
      }

      setState(() => _isAnalyzing = false);
      _showResultBottomSheet(scan);
    } catch (e) {
      if (!mounted) return;
      setState(() => _isAnalyzing = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
      );
    }
  }

  void _showResultBottomSheet(Map<String, dynamic> scan) {
    final isSimulated = scan['analysis_mode'] == 'simulation';
    final confidence = scan['confidence'];
    final confidenceText = confidence == null
        ? '-'
        : '${((double.tryParse(confidence.toString()) ?? 0) * 100).toStringAsFixed(1)}%';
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
          initialChildSize: 0.75,
          maxChildSize: 0.95,
          minChildSize: 0.5,
          builder: (context, scrollController) {
            return SingleChildScrollView(
              controller: scrollController,
              padding: const EdgeInsets.only(
                  left: 24, right: 24, top: 24, bottom: 32),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Center(
                    child: Container(
                      width: 50,
                      height: 5,
                      decoration: BoxDecoration(
                        color: Colors.grey[300],
                        borderRadius: BorderRadius.circular(10),
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),
                  const Icon(Icons.eco, size: 64, color: Colors.green),
                  const SizedBox(height: 12),
                  const Text('Hasil Klasifikasi',
                      textAlign: TextAlign.center,
                      style: TextStyle(
                          fontSize: 20, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Text(
                    scan['waste_name']?.toString() ?? 'Belum teridentifikasi',
                    textAlign: TextAlign.center,
                    style: const TextStyle(
                        fontSize: 26,
                        fontWeight: FontWeight.bold,
                        color: Colors.green),
                  ),
                  const SizedBox(height: 4),
                  Text('Confidence: $confidenceText',
                      textAlign: TextAlign.center,
                      style: const TextStyle(color: Colors.grey)),
                  if (isSimulated) ...[
                    const SizedBox(height: 8),
                    const Center(
                      child: Chip(
                        backgroundColor: Color(0xFFFFF3E0),
                        label: Text('MODE SIMULASI',
                            style: TextStyle(
                                color: Colors.orange,
                                fontWeight: FontWeight.bold)),
                      ),
                    ),
                  ],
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
                            Text(destinationDescription,
                                style: const TextStyle(color: Colors.black87)),
                          ],
                        ],
                      ),
                    ),
                  ],
                  const SizedBox(height: 16),
                  _infoRow('Kategori', scan['waste_category']?.toString() ?? '-'),
                  _infoRow('Tipe', scan['waste_type']?.toString() ?? '-'),
                  _infoRow(
                      'Rekomendasi',
                      destinationLabel ??
                          _recommendationLabel(
                              scan['recommendation_type']?.toString())),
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
                          const Row(
                            children: [
                              Icon(Icons.warning_amber,
                                  color: Colors.red, size: 20),
                              SizedBox(width: 6),
                              Text('Perhatian',
                                  style: TextStyle(
                                      color: Colors.red,
                                      fontWeight: FontWeight.bold)),
                            ],
                          ),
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
                  FilledButton(
                    onPressed: () => Navigator.pop(context),
                    style: FilledButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      backgroundColor: Colors.green,
                    ),
                    child: const Text('Selesai'),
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

  Widget _infoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(width: 110, child: Text(label, style: const TextStyle(color: Colors.grey))),
          Expanded(child: Text(value, style: const TextStyle(fontWeight: FontWeight.w600))),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.black,
      body: Stack(
        children: [
          Positioned.fill(
            child: _selectedImage != null
                ? Image.file(_selectedImage!, fit: BoxFit.cover)
                : Container(
                    color: Colors.black,
                    child: const Center(
                      child: Text('Arahkan kamera ke sampah organik', style: TextStyle(color: Colors.white70, fontSize: 16)),
                    ),
                  ),
          ),
          if (_selectedImage == null)
            Positioned.fill(
              child: ColorFiltered(
                colorFilter: ColorFilter.mode(Colors.black.withValues(alpha: 0.6), BlendMode.srcOut),
                child: Stack(
                  children: [
                    Container(
                      decoration: const BoxDecoration(color: Colors.black, backgroundBlendMode: BlendMode.dstOut),
                    ),
                    Center(
                      child: Container(
                        width: 280,
                        height: 280,
                        decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(24)),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          if (_selectedImage == null)
            Center(
              child: Container(
                width: 280,
                height: 280,
                decoration: BoxDecoration(border: Border.all(color: Colors.white, width: 3), borderRadius: BorderRadius.circular(24)),
              ),
            ),
          if (_selectedImage == null)
            const Positioned(
              top: 100,
              left: 0,
              right: 0,
              child: Text('Posisikan sampah di dalam kotak', textAlign: TextAlign.center, style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            ),
          Positioned(
            bottom: 40,
            left: 24,
            right: 24,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                if (_isAnalyzing) ...[
                  Text(_progressMessage, style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  const LinearProgressIndicator(color: Colors.green),
                  const SizedBox(height: 12),
                ],
                if (_selectedImage != null)
                  FilledButton.icon(
                    onPressed: _isAnalyzing ? null : _analyzeImage,
                    icon: _isAnalyzing
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Icon(Icons.search),
                    label: Text(_isAnalyzing ? 'Menganalisis...' : 'Analisis Gambar'),
                    style: FilledButton.styleFrom(
                      backgroundColor: Colors.green,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      minimumSize: const Size(double.infinity, 50),
                    ),
                  ),
                if (_selectedImage != null) const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                  children: [
                    _buildCircleButton(icon: Icons.photo_library, label: 'Galeri', onTap: _isAnalyzing ? null : () => _pickImage(ImageSource.gallery)),
                    _buildCircleButton(icon: Icons.camera_alt, label: 'Kamera', onTap: _isAnalyzing ? null : () => _pickImage(ImageSource.camera)),
                    if (_selectedImage != null)
                      _buildCircleButton(
                        icon: Icons.refresh,
                        label: 'Ulangi',
                        onTap: _isAnalyzing ? null : () => setState(() => _selectedImage = null),
                      ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCircleButton({required IconData icon, required String label, VoidCallback? onTap}) {
    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        CircleAvatar(
          radius: 28,
          backgroundColor: Colors.white.withValues(alpha: 0.2),
          child: IconButton(icon: Icon(icon, color: Colors.white, size: 28), onPressed: onTap),
        ),
        const SizedBox(height: 4),
        Text(label, style: const TextStyle(color: Colors.white, fontSize: 12)),
      ],
    );
  }
}

