function convertMysqlDateToDateID(value) {
    let date = new Date(value);
    let ye = new Intl.DateTimeFormat("en", {
        year: "numeric",
    }).format(date);
    let mo = new Intl.DateTimeFormat("en", {
        month: "2-digit",
    }).format(date);
    let da = new Intl.DateTimeFormat("en", {
        day: "2-digit",
    }).format(date);

    return `${da}-${mo}-${ye}`;
}

const formatCurrency = function (nilai, prefix = "Rp ", separator = ".") {
    const number_string = nilai.toString();
    const sisa = number_string.length % 3;
    const ribuan = number_string.substr(sisa).match(/\d{3}/g);
    let rupiah = number_string.substr(0, sisa);

    if (ribuan) {
        const sep = sisa ? separator : "";
        rupiah += sep + ribuan.join(".");
    }

    return prefix + rupiah;
};
