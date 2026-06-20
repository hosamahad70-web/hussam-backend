import 'package:dio/dio.dart';
import '../storage/token_storage.dart';

class ApiClient {
  late Dio dio;
  final TokenStorage _tokenStorage;

  final String baseUrl = "http://10.0.2.2:8000/api";

  ApiClient(this._tokenStorage) {
    dio = Dio(
      BaseOptions(
        baseUrl: baseUrl,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        connectTimeout: const Duration(seconds: 10),
        receiveTimeout: const Duration(seconds: 10),
      ),
    );

    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          final token = await _tokenStorage.getToken();
          if (token != null) {
            options.headers['Authorization'] = 'Bearer $token';
          }
          return handler.next(options);
        },
        onError: (DioException e, handler) async {
          if (e.response?.statusCode == 401) {
            await _tokenStorage.deleteToken();
          }
          return handler.next(e);
        },
      ),
    );
  }
}
