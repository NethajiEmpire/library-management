$(document).ready(function () {
    loadBooks();
});

function loadBooks() {
    $.get("fetch.php", function (data) {
        $("#bookTable").html(data);
    });
}

function addBook() {
    $.post("insert.php", {
        title: $("#title").val(),
        author: $("#author").val(),
        quantity: $("#quantity").val()
    }, function () {
        loadBooks();
        clearForm();
    });
}

function editBook(book) {
    $("#book_id").val(book.id);
    $("#title").val(book.title);
    $("#author").val(book.author);
    $("#quantity").val(book.quantity);
}

function updateBook() {
    $.post("update.php", {
        id: $("#book_id").val(),
        title: $("#title").val(),
        author: $("#author").val(),
        quantity: $("#quantity").val()
    }, function () {
        loadBooks();
        clearForm();
    });
}

function deleteBook(id) {
    if (confirm("Delete book?")) {
        $.post("delete.php", { id: id }, function () {
            loadBooks();
        });
    }
}

function clearForm() {
    $("#book_id").val("");
    $("#title").val("");
    $("#author").val("");
    $("#quantity").val("");
}
