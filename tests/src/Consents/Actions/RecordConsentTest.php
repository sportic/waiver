<?php

namespace Sportic\Waiver\Tests\Consents\Actions;

use Nip\Http\Request\PsrRequest;
use Nip\Records\Locator\ModelLocator;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Sportic\Waiver\Consents\Actions\RecordConsent;
use Sportic\Waiver\Consents\Models\WaiverConsents;
use Sportic\Waiver\Devices\Actions\Create\FindOrCreateDevice;
use Sportic\Waiver\Devices\Models\WaiverDevices;
use Symfony\Component\HttpFoundation\Request;

class RecordConsentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        ModelLocator::set(WaiverDevices::class, new WaiverDevices());
    }

    public function test_request_metadata_is_preserved_for_symfony_and_nip_requests(): void
    {
        $request = Request::create('/', 'GET', [], [], [], [
            'REMOTE_ADDR' => '192.0.2.1',
            'HTTP_USER_AGENT' => 'Test browser',
        ]);

        foreach ([$request, new PsrRequest($request)] as $input) {
            $action = new RecordConsent(new WaiverConsents());
            self::assertSame($action, $action->withRequest($input));

            $storedRequest = self::propertyValue($action, 'request');
            $deviceAction = FindOrCreateDevice::fromRequest($storedRequest);
            $data = self::propertyValue($deviceAction, 'data');

            self::assertSame(['ip' => '192.0.2.1', 'user_agent' => 'Test browser'], $data);
        }
    }

    public function test_request_without_device_metadata(): void
    {
        $request = new Request();
        $action = new RecordConsent(new WaiverConsents());
        $action->withRequest(new PsrRequest($request));

        $storedRequest = self::propertyValue($action, 'request');
        $deviceAction = FindOrCreateDevice::fromRequest($storedRequest);
        $data = self::propertyValue($deviceAction, 'data');

        self::assertSame(['ip' => null, 'user_agent' => null], $data);
    }

    private static function propertyValue(object $object, string $name): mixed
    {
        $property = new ReflectionProperty($object, $name);
        if (PHP_VERSION_ID < 80100) {
            $property->setAccessible(true);
        }

        return $property->getValue($object);
    }
}
