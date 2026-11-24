<?php
namespace App\Contracts;
interface QRCodeGeneratorInterface { public function generate(string $data): string; }
