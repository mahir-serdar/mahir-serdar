/// Source-derived adaptation of the EOS customer survey question mapping.
/// No Flutter widgets, generated template classes or production data included.
enum QuestionKind { radioButton, input, checkbox, textArea, unknown }

QuestionKind questionKind(Object? type) => switch (type) {
  'singleOption' => QuestionKind.radioButton,
  'Text' => QuestionKind.input,
  'multipleOption' => QuestionKind.checkbox,
  'TextArea' => QuestionKind.textArea,
  _ => QuestionKind.unknown,
};

final class SurveySelection {
  final Object? id;
  final String text;
  final Object? value;

  const SurveySelection({required this.id, required this.text, required this.value});

  factory SurveySelection.fromJson(Map<String, Object?> json, QuestionKind kind) {
    final id = json['id'];
    if (id != null && id is! int && id is! String) {
      throw const FormatException('Invalid selection identifier');
    }
    return SurveySelection(
      id: id,
      text: json['text'] is String ? json['text'] as String : '',
      value: kind == QuestionKind.checkbox ? false : id,
    );
  }

  Map<String, Object?> toJson() => {'id': id, 'text': text, 'title': text, 'value': value};
}

final class SurveyQuestion {
  final QuestionKind kind;
  final String text;
  final List<SurveySelection> selections;

  SurveyQuestion._(this.kind, this.text, List<SurveySelection> selections)
      : selections = List.unmodifiable(selections);

  factory SurveyQuestion.fromJson(Map<String, Object?> json) {
    final kind = questionKind(json['type']);
    final raw = json['selections'];
    if (raw != null && raw is! List) {
      throw const FormatException('Expected a selection list');
    }
    final selections = <SurveySelection>[];
    for (final entry in (raw as List? ?? const [])) {
      if (entry is! Map<String, Object?>) {
        throw const FormatException('Expected a selection object');
      }
      selections.add(SurveySelection.fromJson(entry, kind));
    }
    return SurveyQuestion._(kind, json['text'] is String ? json['text'] as String : '', selections);
  }
}
