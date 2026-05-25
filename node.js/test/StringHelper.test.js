const StringHelper = require('../src/StringHelper');

describe('StringHelper Tests', () => {

    let helper;

    beforeEach(() => {
        helper = new StringHelper();
    });

    // truncate

    test('truncate texto largo', () => {

        expect(
            helper.truncate("Hola mundo", 4)
        ).toBe("Hola...");
    });

    test('truncate texto corto', () => {

        expect(
            helper.truncate("Hola", 10)
        ).toBe("Hola");
    });

    test('truncate maxLength invalido', () => {

        expect(() => {
            helper.truncate("Hola", 0);
        }).toThrow("maxLength debe ser mayor que 0");
    });

    // toSlug

    test('toSlug convierte correctamente', () => {

        expect(
            helper.toSlug("¡Hola Mundo! 2024")
        ).toBe("hola-mundo-2024");
    });

    test('toSlug elimina caracteres especiales', () => {

        expect(
            helper.toSlug("Node.js & PHP")
        ).toBe("nodejs-php");
    });

    // countWords

    test('countWords cuenta palabras', () => {

        expect(
            helper.countWords("Hola mundo desde Jest")
        ).toBe(4);
    });

    test('countWords maneja espacios vacios', () => {

        expect(
            helper.countWords("     ")
        ).toBe(0);
    });

});