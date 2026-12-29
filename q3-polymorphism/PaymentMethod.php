<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 3 - Polymorphism (PaymentMethod interface)
 */

interface PaymentMethod
{
  public function getName(): string;
  public function getFee(float $amount): float;
}