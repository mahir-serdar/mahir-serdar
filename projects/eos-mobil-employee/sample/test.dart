import 'task_adapter.dart';

int count = 0;
void check(bool ok, String message) {
  if (!ok) throw StateError(message);
  count++;
}

void main() {
  check(taskKind('fixing') == TaskKind.fixing, 'fixing');
  check(taskKind('cleaning') == TaskKind.cleaning, 'cleaning');
  check(taskKind('security') == TaskKind.security, 'security');
  check(taskKind('shopping') == TaskKind.shopping, 'shopping');
  check(taskKind(null) == TaskKind.other, 'null fallback');
  check(taskKind('demo') == TaskKind.other, 'unknown fallback');
  final item = MissingItem.fromJson({'item': 4, 'name': 'Synthetic item'});
  check(item.item == 4 && item.value == 'Synthetic item', 'integer id');
  check(MissingItem.fromJson({'item': '5', 'name': 'Demo'}).item == 5, 'string id');
  check(item.toJson()['item'] == 4 && item.toJson()['value'] == 'Synthetic item', 'output fields');
  check(!item.toJson().containsKey('name'), 'asymmetric mapping');
  for (final raw in <Map<String, Object?>>[
    {'item': 'bad', 'name': 'Demo'}, {'name': 'Demo'}, {'item': 3, 'name': 3},
  ]) {
    try {
      MissingItem.fromJson(raw);
      throw StateError('expected format error');
    } on FormatException { check(true, 'invalid input rejected'); }
  }
  print('$count checks passed');
}
