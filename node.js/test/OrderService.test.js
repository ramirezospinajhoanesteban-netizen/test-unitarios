const {
    OrderService,
    InsufficientStockError
} = require('../src/OrderService');

describe('OrderService Tests', () => {

    let inventoryMock;
    let notificationMock;
    let service;

    beforeEach(() => {

        inventoryMock = {
            getStock: jest.fn(),
            decreaseStock: jest.fn()
        };

        notificationMock = {
            sendConfirmation: jest.fn()
        };

        service = new OrderService(
            inventoryMock,
            notificationMock
        );
    });

    test(
        'placeOrder_ValidOrder_DecreasesStockAndSendsNotification',
        () => {

            inventoryMock.getStock.mockReturnValue(10);

            const result = service.placeOrder(
                1,
                100,
                2
            );

            expect(result.status).toBe('confirmed');

            expect(
                inventoryMock.decreaseStock
            ).toHaveBeenCalled();

            expect(
                notificationMock.sendConfirmation
            ).toHaveBeenCalled();
        }
    );

    test(
        'placeOrder_InsufficientStock_ThrowsException',
        () => {

            inventoryMock.getStock.mockReturnValue(1);

            expect(() => {

                service.placeOrder(1, 100, 5);

            }).toThrow(InsufficientStockError);
        }
    );

    test(
        'placeOrder_InvalidQuantity_ThrowsException',
        () => {

            expect(() => {

                service.placeOrder(1, 100, 0);

            }).toThrow("Cantidad invalida");
        }
    );

    test(
        'placeOrder_OnSuccess_NotificationServiceCalledOnce',
        () => {

            inventoryMock.getStock.mockReturnValue(10);

            service.placeOrder(1, 100, 2);

            expect(
                notificationMock.sendConfirmation
            ).toHaveBeenCalledTimes(1);
        }
    );

});