<?php

/**
* Get Survey Question Type Convert
*
* @param array $args
*/
if ( !function_exists('get_question_type_convert')) {

  function get_question_type_convert($type)
  {
      $types = [
        'text'     => 'Text',
        'textarea' => 'TextArea',
        'select'   => 'singleOption',
        'radio'    => 'singleOption',
        'check'    => 'multipleOption'
      ];

      return $types[$type];
  }
}
