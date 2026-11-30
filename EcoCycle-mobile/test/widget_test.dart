import 'package:flutter_test/flutter_test.dart';
import 'package:ecocycle/app/app.dart';
import 'package:ecocycle/core/services/service_locator.dart';

void main() {
  testWidgets('shows the EcoCycle login screen', (WidgetTester tester) async {
    await sl.reset();
    await setupServiceLocator();

    await tester.pumpWidget(const EcoCycleApp());
    await tester.pumpAndSettle();

    expect(find.text('Selamat Datang'), findsOneWidget);
  });
}
