class ApiConstants {
  // Android emulator: 10.0.2.2 mengarah ke host PC.
  // iOS simulator: gunakan http://127.0.0.1:8000/api/v1
  // Perangkat fisik: gunakan IP LAN komputer yang menjalankan Laravel.
  static const String baseUrl = 'http://192.168.1.13:8000/api/v1';

  static const Duration connectTimeout = Duration(seconds: 15);
  static const Duration receiveTimeout = Duration(seconds: 60);

  static const String tokenKey = 'ecocycle_token';
}
