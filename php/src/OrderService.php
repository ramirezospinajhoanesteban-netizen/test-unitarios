<?php

class InsufficientStockError extends Exception {}

interface IInventoryRepository
{

    public function getStock($productId);

    public function decreaseStock($productId, $quantity);
}

interface INotificationService
{

    public function sendConfirmation($userId, $orderId);
}

class OrderService
{

    private $inventoryRepository;
    private $notificationService;

    public function __construct(
        IInventoryRepository $inventoryRepository,
        INotificationService $notificationService
    ) {

        $this->inventoryRepository = $inventoryRepository;
        $this->notificationService = $notificationService;
    }

    public function placeOrder(
        $userId,
        $productId,
        $quantity
    ) {

        if ($quantity <= 0) {

            throw new Exception(
                "Cantidad invalida"
            );
        }

        $stock =
            $this->inventoryRepository
            ->getStock($productId);

        if ($stock < $quantity) {

            throw new InsufficientStockError(
                "Stock insuficiente"
            );
        }

        $this->inventoryRepository
            ->decreaseStock(
                $productId,
                $quantity
            );

        $order = [
            'orderId' => 1,
            'userId' => $userId,
            'productId' => $productId,
            'quantity' => $quantity,
            'status' => 'confirmed'
        ];

        $this->notificationService
            ->sendConfirmation(
                $userId,
                $order['orderId']
            );

        return $order;
    }
}
