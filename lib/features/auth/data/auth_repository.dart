import 'package:dio/dio.dart';
import '../../../core/network/api_client.dart';
import '../../../core/storage/token_storage.dart';

class AuthRepository {
  final ApiClient _apiClient;
  final TokenStorage _tokenStorage;

  AuthRepository(this._apiClient, this._tokenStorage);

  Future<bool> login(String email, String password) async {
    try {
      final response = await _apiClient.dio.post(
        '/login',
        data: {
          'email': email,
          'password': password,
        },
      );

      final token = response.data['token'];

      if (token != null) {
        await _tokenStorage.saveToken(token);
        return true;
      }

      return false;
    } on DioException catch (e) {
      throw Exception(
        e.response?.data['message'] ?? 'Login failed',
      );
    }
  }

  Future<void> logout() async {
    try {
      await _apiClient.dio.post('/logout');
    } finally {
      await _tokenStorage.deleteToken();
    }
  }

  Future<bool> isLoggedIn() async {
    final token = await _tokenStorage.getToken();
    return token != null;
  }
}
