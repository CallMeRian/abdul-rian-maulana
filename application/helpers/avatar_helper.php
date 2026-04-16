<?php
defined('BASEPATH') or exit('No direct script access allowed');

function getInitials($name)
{
  if (!$name) return '';

  $words = preg_split('/\s+/', trim($name));

  if (count($words) >= 2) {
    return strtoupper(
      mb_substr($words[0], 0, 1) .
        mb_substr($words[1], 0, 1)
    );
  }

  return strtoupper(mb_substr($words[0], 0, 1));
}

function avatarColor($name)
{
  $colors = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#06b6d4'];
  return $colors[crc32($name) % count($colors)];
}
