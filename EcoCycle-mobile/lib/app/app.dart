import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart'; // Tambahkan ini
import 'router/app_router.dart';
import 'theme/app_theme.dart';
import '../features/auth/presentation/cubit/auth_cubit.dart'; // Tambahkan ini

class EcoCycleApp extends StatelessWidget {
  const EcoCycleApp({super.key});

  @override
  Widget build(BuildContext context) {
    // Bungkus dengan BlocProvider
    return BlocProvider(
      create: (context) => AuthCubit(), 
      child: MaterialApp.router(
        title: 'EcoCycle',
        debugShowCheckedModeBanner: false,
        theme: AppTheme.light,
        routerConfig: AppRouter.router,
      ),
    );
  }
}