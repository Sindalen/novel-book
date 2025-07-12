<?php

namespace App\Enums;

enum UserRole: int
{
  case ADMIN = 1;
  case READER = 2;
  case AUTHOR = 3;
}
