/// Source-derived adaptation of EOS Employee's task classification
/// and MissingList parsing/serialization behavior.
enum TaskKind { fixing, cleaning, security, shopping, other }

TaskKind taskKind(Object? value) => switch (value) {
  'fixing' => TaskKind.fixing,
  'cleaning' => TaskKind.cleaning,
  'security' => TaskKind.security,
  'shopping' => TaskKind.shopping,
  _ => TaskKind.other,
};

final class MissingItem {
  final int item;
  final String value;

  const MissingItem({required this.item, required this.value});

  factory MissingItem.fromJson(Map<String, Object?> json) {
    final raw = json['item'];
    final id = raw is int ? raw : (raw is String ? int.tryParse(raw) : null);
    final name = json['name'];
    if (id == null || name is! String) {
      throw const FormatException('Invalid missing item');
    }
    return MissingItem(item: id, value: name);
  }

  // The original adapter reads name and emits value.
  Map<String, Object?> toJson() => {'value': value, 'item': item};
}
