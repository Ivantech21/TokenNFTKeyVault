<?php
/**
 * Tests for TokenNFTKeyVault
 */

use PHPUnit\Framework\TestCase;
use Tokennftkeyvault\Tokennftkeyvault;

class TokennftkeyvaultTest extends TestCase {
    private Tokennftkeyvault $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftkeyvault(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftkeyvault::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
