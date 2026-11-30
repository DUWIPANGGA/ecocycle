import 'package:flutter/material.dart';
import '../../../../core/network/api_client.dart';
import '../../../../core/services/service_locator.dart';

class RewardsPage extends StatefulWidget {
  const RewardsPage({super.key});

  @override
  State<RewardsPage> createState() => _RewardsPageState();
}

class _RewardsPageState extends State<RewardsPage> {
  bool _isLoading = true;
  String? _error;
  int _balance = 0;
  int _totalEarned = 0;
  int _totalSpent = 0;
  List<dynamic> _rewards = [];
  List<dynamic> _redemptions = [];
  int? _redeemingId;

  @override
  void initState() {
    super.initState();
    _loadRewards();
  }

  Future<void> _loadRewards() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final response = await sl<ApiClient>().get('/rewards');
      if (!mounted) return;

      if (response['success'] == true) {
        final data = response['data'] as Map<String, dynamic>? ?? {};
        setState(() {
          _balance = _asInt(data['balance']);
          _totalEarned = _asInt(data['total_earned']);
          _totalSpent = _asInt(data['total_spent']);
          _rewards = data['rewards'] as List<dynamic>? ?? [];
          _redemptions = data['recent_redemptions'] as List<dynamic>? ?? [];
          _isLoading = false;
        });
      } else {
        setState(() {
          _error = response['message']?.toString() ?? 'Gagal memuat hadiah';
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString().replaceFirst('Exception: ', '');
          _isLoading = false;
        });
      }
    }
  }

  int _asInt(dynamic value) {
    if (value is num) return value.toInt();
    return int.tryParse(value?.toString() ?? '') ?? 0;
  }

  IconData _iconFor(String? key) {
    return switch (key) {
      'eco' => Icons.eco,
      'cleaning_services' => Icons.cleaning_services,
      'pets' => Icons.pets,
      'local_florist' => Icons.local_florist,
      'local_cafe' => Icons.local_cafe,
      _ => Icons.card_giftcard,
    };
  }

  void _showProductDetail(Map<String, dynamic> reward) {
    final cost = _asInt(reward['cost']);
    final canAfford = _balance >= cost;
    final isAvailable = reward['is_available'] != false;

    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return Padding(
          padding: const EdgeInsets.all(24.0),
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
              Icon(
                _iconFor(reward['icon']?.toString()),
                size: 80,
                color: Colors.green,
              ),
              const SizedBox(height: 16),
              Text(
                reward['name']?.toString() ?? 'Hadiah',
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                reward['description']?.toString() ?? '',
                textAlign: TextAlign.center,
                style: const TextStyle(color: Colors.grey),
              ),
              const SizedBox(height: 16),
              Text(
                'Biaya: $cost Koin',
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: Colors.orange,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                'Saldo Anda: $_balance Koin',
                textAlign: TextAlign.center,
                style: const TextStyle(color: Colors.grey),
              ),
              const SizedBox(height: 24),
              FilledButton(
                onPressed: (canAfford && isAvailable && _redeemingId == null)
                    ? () {
                        Navigator.pop(context);
                        _redeemReward(reward);
                      }
                    : null,
                style: FilledButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  backgroundColor: canAfford && isAvailable
                      ? Colors.green
                      : Colors.grey,
                ),
                child: Text(
                  !isAvailable
                      ? 'Stok Habis'
                      : (canAfford ? 'Konfirmasi Tukar' : 'Koin Tidak Cukup'),
                ),
              ),
              const SizedBox(height: 8),
              OutlinedButton(
                onPressed: () => Navigator.pop(context),
                child: const Text('Batal'),
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _redeemReward(Map<String, dynamic> reward) async {
    final id = _asInt(reward['id']);
    setState(() => _redeemingId = id);

    try {
      final response =
          await sl<ApiClient>().post('/rewards/$id/redeem', data: const {});
      if (!mounted) return;

      if (response['success'] != true) {
        throw Exception(response['message'] ?? 'Penukaran gagal');
      }

      final data = response['data'] as Map<String, dynamic>? ?? {};
      final newBalance = _asInt(data['balance']);

      setState(() {
        _balance = newBalance;
        _redeemingId = null;
      });

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            'Berhasil menukar ${reward['name']}. Saldo: $newBalance Koin',
          ),
          backgroundColor: Colors.green,
        ),
      );

      await _loadRewards();
    } catch (e) {
      if (!mounted) return;
      setState(() => _redeemingId = null);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString().replaceFirst('Exception: ', '')),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Tukar Koin'),
        actions: [
          IconButton(onPressed: _loadRewards, icon: const Icon(Icons.refresh)),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _loadRewards,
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
                            FilledButton(
                              onPressed: _loadRewards,
                              child: const Text('Coba Lagi'),
                            ),
                          ],
                        ),
                      ),
                    ],
                  )
                : ListView(
                    padding: const EdgeInsets.all(16),
                    children: [
                      _buildBalanceCard(),
                      const SizedBox(height: 20),
                      const Text(
                        'Katalog Hadiah',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 8),
                      if (_rewards.isEmpty)
                        const Padding(
                          padding: EdgeInsets.all(24),
                          child: Center(
                            child: Text(
                              'Belum ada hadiah tersedia.',
                              style: TextStyle(color: Colors.grey),
                            ),
                          ),
                        )
                      else
                        ..._rewards.map(_buildRewardCard),
                      if (_redemptions.isNotEmpty) ...[
                        const SizedBox(height: 24),
                        const Text(
                          'Penukaran Terakhir',
                          style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 8),
                        ..._redemptions.map(_buildRedemptionTile),
                      ],
                    ],
                  ),
      ),
    );
  }

  Widget _buildBalanceCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFFEF6C00), Color(0xFFFFB74D)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          const Icon(Icons.monetization_on, color: Colors.white, size: 40),
          const SizedBox(height: 8),
          const Text(
            'Koin Anda Saat Ini',
            style: TextStyle(color: Colors.white, fontSize: 16),
          ),
          const SizedBox(height: 4),
          Text(
            '$_balance Koin',
            style: const TextStyle(
              color: Colors.white,
              fontSize: 34,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 12),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceEvenly,
            children: [
              _balanceStat('Didapat', _totalEarned, Icons.add_circle_outline),
              _balanceStat('Terpakai', _totalSpent, Icons.remove_circle_outline),
            ],
          ),
        ],
      ),
    );
  }

  Widget _balanceStat(String label, int value, IconData icon) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, color: Colors.white70, size: 18),
        const SizedBox(width: 6),
        Text(
          '$label: $value',
          style: const TextStyle(color: Colors.white70),
        ),
      ],
    );
  }

  Widget _buildRewardCard(dynamic item) {
    final reward = item as Map<String, dynamic>;
    final cost = _asInt(reward['cost']);
    final canAfford = _balance >= cost;
    final isAvailable = reward['is_available'] != false;

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: ListTile(
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        leading: Icon(
          _iconFor(reward['icon']?.toString()),
          color: Colors.green,
          size: 40,
        ),
        title: Text(
          reward['name']?.toString() ?? 'Hadiah',
          style: const TextStyle(fontWeight: FontWeight.bold),
        ),
        subtitle: Text(
          '$cost Koin${isAvailable ? '' : ' · Stok habis'}',
          style: TextStyle(color: canAfford && isAvailable ? Colors.green : Colors.grey),
        ),
        trailing: _redeemingId == _asInt(reward['id'])
            ? const SizedBox(
                width: 20,
                height: 20,
                child: CircularProgressIndicator(strokeWidth: 2),
              )
            : const Icon(Icons.chevron_right),
        onTap: () => _showProductDetail(reward),
      ),
    );
  }

  Widget _buildRedemptionTile(dynamic item) {
    final redemption = item as Map<String, dynamic>;
    final reward = redemption['reward'] as Map<String, dynamic>? ?? {};
    final redeemedAt = (redemption['redeemed_at']?.toString() ?? '')
        .replaceFirst('T', ' ')
        .split('.')
        .first;

    return Card(
      margin: const EdgeInsets.only(bottom: 8),
      child: ListTile(
        leading: const Icon(Icons.check_circle, color: Colors.green),
        title: Text(reward['name']?.toString() ?? 'Hadiah'),
        subtitle: Text('${redemption['cost']} Koin · $redeemedAt'),
        trailing: Text(
          redemption['status']?.toString() ?? '',
          style: const TextStyle(color: Colors.grey, fontSize: 12),
        ),
      ),
    );
  }
}
