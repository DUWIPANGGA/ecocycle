import 'package:flutter/material.dart'; // Gunakan flutter/material.dart agar lebih standar
import '../../../dashboard/presentation/pages/dashboard_page.dart';
import '../../../scan/presentation/pages/scan_page.dart';
import '../../../rewards/presentation/pages/rewards_page.dart';
import '../../../history/presentation/pages/history_page.dart';
import '../../../profile/presentation/pages/profile_page.dart';

// 1. Ubah _MainShellState menjadi MainShellState
final GlobalKey<MainShellState> mainShellKey = GlobalKey<MainShellState>();

class MainShell extends StatefulWidget {
  const MainShell({super.key});

  @override
  // 2. Ubah return createState menjadi MainShellState
  State<MainShell> createState() => MainShellState(); 
}

// 3. Ubah nama class menjadi MainShellState
class MainShellState extends State<MainShell> { 
  int _currentIndex = 0;

  final List<Widget> _pages = const [
    DashboardPage(),
    RewardsPage(),
    ScanPage(),
    HistoryPage(),
    ProfilePage(),
  ];

  // Method untuk berpindah tab dari luar
  void changeTab(int index) {
    setState(() {
      _currentIndex = index;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _pages[_currentIndex],
      bottomNavigationBar: NavigationBar(
        selectedIndex: _currentIndex,
        onDestinationSelected: (index) {
          setState(() {
            _currentIndex = index;
          });
        },
        destinations: const [
          NavigationDestination(icon: Icon(Icons.home), label: 'Beranda'),
          NavigationDestination(icon: Icon(Icons.stars), label: 'Tukar'),
          NavigationDestination(icon: Icon(Icons.camera_alt), label: 'Pindai'),
          NavigationDestination(icon: Icon(Icons.history), label: 'Riwayat'),
          NavigationDestination(icon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}