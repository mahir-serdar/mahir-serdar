<?php

/**
* Get Survey Type Convert
*
* @param array $args
*/
if ( !function_exists('api_get_survey_type_convert')) {

  function api_get_survey_type_convert($type)
  {
      $types = [
        'text'     => 'TextAnswer',
        'textarea' => 'TextAnswer',
        'select'   => 'multipleOption',
        'radio'    => 'singleOption',
        'check'    => 'multipleOption'
      ];

      return $types[$type];
  }
}
