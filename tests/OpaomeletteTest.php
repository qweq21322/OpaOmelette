<?php
/**
 * Tests for OpaOmelette
 */

use PHPUnit\Framework\TestCase;
use Opaomelette\Opaomelette;

class OpaomeletteTest extends TestCase {
    private Opaomelette $instance;

    protected function setUp(): void {
        $this->instance = new Opaomelette(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Opaomelette::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
