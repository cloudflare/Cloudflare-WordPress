<?php

namespace Cloudflare\APO\Tests\Unit\WordPress;

use Cloudflare\APO\Integration\DefaultIntegration;
use Cloudflare\APO\WordPress\WordPressClientAPI;
use phpmock\phpunit\PHPMock;

class WordPressClientAPITest extends \PHPUnit\Framework\TestCase
{
    use PHPMock;

    private const ZONE_FOUND = array('success' => true, 'result' => array(array('id' => 'zone-id', 'name' => 'example.com')));
    private const ZONE_MISSING = array('success' => true, 'result' => array());
    private const API_ERROR = array('success' => false, 'result' => array());

    /** @var array<int, int> The expiration of each wp_cache_set() call. */
    private $expirations = array();

    /**
     * @param array<string, mixed> $response
     */
    private function getZoneTag(array $response): ?string
    {
        $integration = new DefaultIntegration(
            $this->createMock('Cloudflare\APO\Integration\DefaultConfig'),
            $this->createMock('Cloudflare\APO\Integration\IntegrationAPIInterface'),
            $this->createMock('Cloudflare\APO\Integration\DataStoreInterface'),
            $this->createMock('Cloudflare\APO\Integration\DefaultLogger')
        );
        $clientAPI = $this->getMockBuilder(WordPressClientAPI::class)
            ->setConstructorArgs(array($integration))
            ->onlyMethods(array('callAPI'))
            ->getMock();
        $clientAPI->method('callAPI')->willReturn($response);

        $this->getFunctionMock('Cloudflare\APO\WordPress', 'wp_cache_get')->expects($this->any())->willReturn(false);
        $this->getFunctionMock('Cloudflare\APO\WordPress', 'wp_cache_set')->expects($this->any())->willReturnCallback(
            function ($key, $value, $group = '', $expiration = 0) {
                $this->expirations[] = $expiration;

                return true;
            }
        );

        return $clientAPI->getZoneTag('example.com');
    }

    public function testGetZoneTagCachesTheZoneWithoutExpiration()
    {
        $this->assertSame('zone-id', $this->getZoneTag(self::ZONE_FOUND));
        $this->assertSame(array(0), $this->expirations);
    }

    /**
     * A persistent object cache keeps an entry without an expiration, so one
     * failed lookup would stop every later cache purge.
     *
     * @dataProvider zoneNotFoundResponses
     *
     * @param array<string, mixed> $response
     */
    public function testGetZoneTagCachesAMissingZoneBriefly(array $response)
    {
        $this->assertNull($this->getZoneTag($response));
        $this->assertSame(array(60), $this->expirations);
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function zoneNotFoundResponses(): array
    {
        return array(
            'API error' => array(self::API_ERROR),
            'zone not in the account' => array(self::ZONE_MISSING),
        );
    }
}
