<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (Timestampable trait)
 */

trait Timestampable
{
  public function stamp(string $date): string
  {
    return "Generated on {$date}";
  }
}