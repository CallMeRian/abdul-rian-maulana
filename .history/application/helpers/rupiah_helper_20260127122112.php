<?php
defined('BASEPATH') or exit('No direct script access allowed');

function rupiah($angka)
{
  return 'Rp ' . number_format($angka, 0, ',', '.');
}
