class StringHelper {

    truncate(text, maxLength, suffix = "...") {

        if (maxLength <= 0) {
            throw new Error("maxLength debe ser mayor que 0");
        }

        if (text.length <= maxLength) {
            return text;
        }

        return text.substring(0, maxLength) + suffix;
    }

    toSlug(text) {

        return text
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-z0-9\s-]/g, "")
            .trim()
            .replace(/\s+/g, "-");
    }

    countWords(text) {

        const trimmed = text.trim();

        if (trimmed === "") {
            return 0;
        }

        return trimmed.split(/\s+/).length;
    }
}

module.exports = StringHelper;