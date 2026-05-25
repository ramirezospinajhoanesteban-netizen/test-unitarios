<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/OrderService.php';

class OrderServiceTest extends TestCase
{

    private $inventoryMock;
    private $notificationMock;
    private $service;

    protected function setUp(): void
    {

        $this->inventoryMock =
            $this->createMock(
                IInventoryRepository::class
            );

        $this->notificationMock =
            $this->createMock(
                INotificationService::class
            );

        $this->service = new OrderService(
            $this->inventoryMock,
            $this->notificationMock
        );
    }

    // 1

    public function testPlaceOrderValidOrderDecreasesStockAndSendsNotification()
    {

        $this->inventoryMock
            ->method('getStock')
            ->willReturn(10);

        $this->inventoryMock
            ->expects($this->once())
            ->method('decreaseStock');

        $this->notificationMock
            ->expects($this->once())
            ->method('sendConfirmation');

        $result = $this->service->placeOrder(
            1,
            100,
            2
        );

        $this->assertEquals(
            'confirmed',
            $result['status']
        );
    }

    // 2

    public function testPlaceOrderInsufficientStockThrowsException()
    {

        $this->inventoryMock
            ->method('getStock')
            ->willReturn(1);

        $this->expectException(
            InsufficientStockError::class
        );

        $this->service->placeOrder(
            1,
            100,
            5
        );
    }

    // 3

    public function testPlaceOrderInvalidQuantityThrowsException()
    {

        $this->expectException(
            Exception::class
        );

        $this->service->placeOrder(
            1,
            100,
            0
        );
    }

    // 4

    public function testPlaceOrderOnSuccessNotificationServiceCalledOnce()
    {

        $this->inventoryMock
            ->method('getStock')
            ->willReturn(10);

        $this->notificationMock
            ->expects($this->once())
            ->method('sendConfirmation');

        $this->service->placeOrder(
            1,
            100,
            2
        );
    }
}
