<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (Exportable interface)
 */

interface Exportable
{
  public function export(array $rows): string;
  public function getFileExtension(): string;
}