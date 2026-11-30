import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../constants/api_constants.dart';

class TokenStorage {
  final FlutterSecureStorage _storage;

  TokenStorage(this._storage);

  Future<void> saveToken(String token) =>
      _storage.write(key: ApiConstants.tokenKey, value: token);

  Future<String?> getToken() =>
      _storage.read(key: ApiConstants.tokenKey);

  Future<void> saveUserName(String name) =>
      _storage.write(key: 'user_name', value: name);

  Future<String?> getUserName() =>
      _storage.read(key: 'user_name');

  Future<void> saveUserEmail(String email) =>
      _storage.write(key: 'user_email', value: email);

  Future<String?> getUserEmail() =>
      _storage.read(key: 'user_email');

  Future<void> saveUserId(int id) =>
      _storage.write(key: 'user_id', value: id.toString());

  Future<int?> getUserId() async {
    final idStr = await _storage.read(key: 'user_id');
    return idStr != null ? int.tryParse(idStr) : null;
  }

  Future<void> clear() async {
    await _storage.delete(key: ApiConstants.tokenKey);
    await _storage.delete(key: 'user_name');
    await _storage.delete(key: 'user_email');
    await _storage.delete(key: 'user_id');
  }
}
