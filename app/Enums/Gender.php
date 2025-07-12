<?php

namespace App\Enums;

class Gender
{
  const Male = [
    'id' => 1,
    'text' => "Male"
  ];
  const Female = [

    'id' => 2,
    'text' => "Female"
  ];
  const Custom = [

    'id' => 3,
    'text' => "Custom"
  ];
  public static function getGenders(): array
  {
    return [
      self::Male['id'] => self::Male['text'],
      self::Female['id'] => self::Female['text'],
      self::Custom['id'] => self::Custom['text'],
    ];
  }
}
