import 'survey_question.dart';

int count = 0;
void check(bool ok, String message) {
  if (!ok) throw StateError(message);
  count++;
}

void main() {
  check(questionKind('singleOption') == QuestionKind.radioButton, 'radio');
  check(questionKind('Text') == QuestionKind.input, 'input');
  check(questionKind('multipleOption') == QuestionKind.checkbox, 'checkbox');
  check(questionKind('TextArea') == QuestionKind.textArea, 'textarea');
  check(questionKind(null) == QuestionKind.unknown, 'null type');
  check(questionKind('demo') == QuestionKind.unknown, 'unknown type');
  final q = SurveyQuestion.fromJson({
    'type': 'multipleOption', 'text': 'Synthetic question',
    'selections': <Map<String, Object?>>[{'id': 1, 'text': 'Demo option'}],
  });
  check(q.kind == QuestionKind.checkbox && q.text == 'Synthetic question', 'question');
  check(q.selections.single.value == false, 'checkbox initial value');
  check(q.selections.single.toJson()['title'] == 'Demo option', 'title mapping');
  check(SurveySelection.fromJson({'id': 'demo'}, QuestionKind.radioButton).value == 'demo', 'radio value');
  check(SurveyQuestion.fromJson({}).selections.isEmpty, 'missing selections');
  try {
    SurveyQuestion.fromJson({'selections': 'bad'});
    throw StateError('expected format error');
  } on FormatException { check(true, 'invalid list rejected'); }
  try {
    q.selections.clear();
    throw StateError('expected immutable list');
  } on UnsupportedError { check(true, 'immutable list'); }
  print('$count checks passed');
}
