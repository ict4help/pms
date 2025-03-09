<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testInvoiceCreation()
    {
        $response = $this->post('/invoices', [
            'customer_name' => 'John Doe',
            'customer_email' => 'johndoe@example.com',
            'items' => [
                ['description' => 'Product A', 'quantity' => 2, 'price' => 100],
            ],
        ]);

        $response->assertRedirect('/invoices');
        $this->assertDatabaseHas('invoices', ['customer_name' => 'John Doe']);
    }

}
