<?php
defined('BASEPATH') or exit('No direct script access allowed');

function getInitials($name)
{
  $words = explode(' ', trim($name));

  if (count($words) >= 2) {
    return strtoupper($words[0][0] . $words[1][0]);
  }

  return strtoupper($words[0][0]);
}
