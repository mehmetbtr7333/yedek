class Fix {
    getPrice(price) {
        let val = $(price).val(); // Burada price parametresi ile gelen elemanın değerini alıyoruz
        val = val.replace(/[^0-9]/g, ''); // Sayısal olmayan karakterleri temizliyoruz
        return val;
    }

    printPrice(value) {
        value = String(value); 
        // Sadece rakamları al ve virgül ile nokta dışındaki karakterleri sil
        value = value.replace(/[^0-9,\.]/g, '');

        // Eğer virgül varsa, virgülü ondalık ayırıcı olarak kabul edelim
        if (value.includes(',')) {
            let parts = value.split(',');

            // Virgülden önceki kısmı (tam sayı) sadece rakam olsun
            parts[0] = parts[0].replace(/\D/g, '');

            // Virgülden sonraki kısmı (ondalık) sadece rakam olsun ve 2 basamağa kadar sınırlayalım
            parts[1] = parts[1].replace(/\D/g, '').substring(0, 2);

            value = parts.join(',');
        } else {
            // Eğer virgül yoksa sadece rakamları alalım
            value = value.replace(/\D/g, '');
        }

        // Binlik ayırıcı ekleyelim
        let integerPart = value.split(',')[0]; // Virgülden önceki kısmı al
        let decimalPart = value.split(',')[1]; // Virgülden sonraki kısmı (küsurat) al

        // Binlik ayırıcı eklemek için her 3 basamaktan bir önceye nokta ekleyelim
        integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        // Eğer decimalPart (küsurat) varsa, virgülden sonra ekleyelim
        if (decimalPart) {
            value = integerPart + ',' + decimalPart;
        } else {
            value = integerPart;
        }

        // Formatlanmış değeri geri döndürüyoruz
        return value;
    }
}

window.Fix = Fix;
