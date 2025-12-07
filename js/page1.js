document.getElementById("addForm").addEventListener("submit", async function (e) {
    e.preventDefault();

    const title = document.getElementById("title").value.trim();
    const content = document.getElementById("content").value.trim();

    if (!title || !content) {
        alert("Будь ласка, заповніть усі поля.");
        return;
    }

    const item = {
        title: title,
        content: content,
        time: Date.now()
    };

    try {
        const response = await fetch("api/save_item.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(item)
        });

        const result = await response.json();

        if (result.success) {
            alert("Елемент додано!");
            document.getElementById("addForm").reset();
        } else {
            alert("Помилка: " + result.message);
        }
    } catch (err) {
        alert("Помилка при надсиланні даних на сервер.");
        console.error(err);
    }
});