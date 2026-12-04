<?php
namespace Tests\Feature;
use Tests\TestCase;
class BasicTest extends TestCase {
 public function test_home_redirects_to_login_when_guest(): void {
  $response=$this->get('/');
  $response->assertRedirect('/login');
 }
}
