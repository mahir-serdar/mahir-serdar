<?php

/**
* Error Json
*
* @param array $args
*/
if ( !function_exists('validator_error_json')) {

  function validator_error_json($errors) {
    $errs = [];

    foreach($errors->all() as $message) {
      $errs[] = $message;
    }

    return $errs;
  }
}