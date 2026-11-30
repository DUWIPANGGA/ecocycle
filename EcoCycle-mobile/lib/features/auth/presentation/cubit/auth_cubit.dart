import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:equatable/equatable.dart';
import '../../../../core/network/api_client.dart';
import '../../../../core/services/service_locator.dart';
import '../../../../core/services/token_storage.dart';

part 'auth_state.dart';

class AuthCubit extends Cubit<AuthState> {
  final ApiClient _apiClient;
  final TokenStorage _tokenStorage;

  AuthCubit()
      : _apiClient = sl<ApiClient>(),
        _tokenStorage = sl<TokenStorage>(),
        super(AuthInitial());

  Future<void> login(String email, String password) async {
    emit(AuthLoading());
    try {
      final response = await _apiClient.post('/auth/login', data: {
        'email': email,
        'password': password,
      });

      if (response['success'] == true) {
        await _persistSession(response['data']);
        emit(AuthSuccess());
      } else {
        emit(AuthFailure(response['message'] ?? 'Login gagal'));
      }
    } catch (e) {
      emit(AuthFailure(e.toString()));
    }
  }

  Future<void> register(String name, String email, String password) async {
    emit(AuthLoading());
    try {
      final response = await _apiClient.post('/auth/register', data: {
        'name': name,
        'email': email,
        'password': password,
      });

      if (response['success'] == true) {
        await _persistSession(response['data']);
        emit(AuthSuccess());
      } else {
        emit(AuthFailure(response['message'] ?? 'Registrasi gagal'));
      }
    } catch (e) {
      emit(AuthFailure(e.toString()));
    }
  }

  Future<void> logout() async {
    try {
      await _apiClient.post('/auth/logout');
    } catch (_) {
      // Token lokal tetap dibersihkan meskipun server tidak dapat dihubungi.
    }
    await _tokenStorage.clear();
    emit(AuthInitial());
  }

  Future<void> refreshProfile() async {
    try {
      final response = await _apiClient.get('/auth/me');
      if (response['success'] == true) {
        await _persistSession({'token': await _tokenStorage.getToken() ?? '', 'user': response['data']});
      }
    } catch (_) {
      // Abaikan kegagalan refresh profil agar UI tetap dapat digunakan.
    }
  }

  Future<void> _persistSession(dynamic data) async {
    if (data is! Map) return;

    final token = data['token']?.toString() ?? '';
    final user = data['user'];

    if (token.isNotEmpty) {
      await _tokenStorage.saveToken(token);
    }

    if (user is Map) {
      await _tokenStorage.saveUserName(user['name']?.toString() ?? 'Pengguna');
      await _tokenStorage.saveUserEmail(user['email']?.toString() ?? '-');
      final id = user['id'];
      if (id is int) {
        await _tokenStorage.saveUserId(id);
      } else if (id != null) {
        await _tokenStorage.saveUserId(int.tryParse(id.toString()) ?? 0);
      }
    }
  }
}
