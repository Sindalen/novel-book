<?php

namespace App\Enums;

enum UserRole: int
{
  const ADMIN = [
    'id' => 1,
    'name' => 'Admin',
  ];
  const READER = [
    'id' => 2,
    'name' => 'Reader',
  ];
  const AUTHOR = [
    'id' => 3,
    'name' => 'Author',
  ];
}
