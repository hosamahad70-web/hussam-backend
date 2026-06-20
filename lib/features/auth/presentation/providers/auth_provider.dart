import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/storage/token_storage.dart';
import '../../../../core/network/api_client.dart';
import '../../data/auth_repository.dart';

final tokenStorageProvider = Provider<TokenStorage>(
  (ref) => SecureTokenStorage(),
);

final apiClientProvider = Provider<ApiClient>(
  (ref) => ApiClient(ref.watch(tokenStorageProvider)),
);

final authRepositoryProvider = Provider<AuthRepository>(
  (ref) => AuthRepository(
    ref.watch(apiClientProvider),
    ref.watch(tokenStorageProvider),
  ),
);

enum AuthStatus { initializing, authenticated, unauthenticated }

class AuthNotifier extends StateNotifier<AuthStatus> {
  final AuthRepository _repository;

  AuthNotifier(this._repository) : super(AuthStatus.initializing) {
    checkAuthStatus();
  }

  Future<void> checkAuthStatus() async {
    await Future.delayed(const Duration(seconds: 1));
    final loggedIn = await _repository.isLoggedIn();
    state =
        loggedIn ? AuthStatus.authenticated : AuthStatus.unauthenticated;
  }

  Future<bool> login(String email, String password) async {
    try {
      final success = await _repository.login(email, password);
      if (success) {
        state = AuthStatus.authenticated;
      }
      return success;
    } catch (e) {
      state = AuthStatus.unauthenticated;
      rethrow;
    }
  }

  Future<void> logout() async {
    await _repository.logout();
    state = AuthStatus.unauthenticated;
  }
}

final authNotifierProvider =
    StateNotifierProvider<AuthNotifier, AuthStatus>(
  (ref) => AuthNotifier(ref.watch(authRepositoryProvider)),
);
