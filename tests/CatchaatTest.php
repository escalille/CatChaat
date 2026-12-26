<?php
/**
 * Tests for CatChaat
 */

use PHPUnit\Framework\TestCase;
use Catchaat\Catchaat;

class CatchaatTest extends TestCase {
    private Catchaat $instance;

    protected function setUp(): void {
        $this->instance = new Catchaat(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Catchaat::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
