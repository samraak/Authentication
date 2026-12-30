<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_new_user(): void
{
     $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ])->assertOk();

    $this->assertDatabaseHas('users', [
        'email' => 'xyz@example.com',
    ]);
}
public function test_name_is_required():void{
    $this->postJson('/api/register', [
        'email' => 'xyz@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ])->assertUnprocessable()
             ->assertJsonValidationErrors('name');
}
public function test_email_is_required():void{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ])->assertUnprocessable()
             ->assertJsonValidationErrors('email');
}
public function test_password_is_required():void{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz@example.com',
        'password_confirmation' => 'password123'
    ])->assertUnprocessable()
             ->assertJsonValidationErrors('password');
}
  public function test_confirm_password_is_required():void{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz@example.com',
        'password' => 'password123'
    ])->assertUnprocessable()
             ->assertJsonValidationErrors('password');
}
public function test_name_must_be_string(): void
{
    $this->postJson('/api/register', [
        'name' => 123,
        'email' => 'xyz@gmail.com',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ])->assertUnprocessable()
      ->assertJsonValidationErrors('name');
}
public function test_email_must_be_valid(): void
{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz123',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ])->assertUnprocessable()
      ->assertJsonValidationErrors('email');
}
public function test_password_must_have_8_charcters(): void
{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz@gmail.com',
        'password' => '1234567',
        'password_confirmation' => '1234567'
    ])->assertUnprocessable()
      ->assertJsonValidationErrors('password');
}
public function test_confirm_password_must_match_with_password(): void
{
    $this->postJson('/api/register', [
        'name' => 'xyz',
        'email' => 'xyz@gmail.com',
        'password' => 'password123',
        'password_confirmation' => 'password124'
    ])->assertUnprocessable()
      ->assertJsonValidationErrors('password');
}
}