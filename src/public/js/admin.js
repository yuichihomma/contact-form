
document.addEventListener("DOMContentLoaded", () => {

    document.addEventListener("click", function (e) {

        if (e.target.classList.contains("delete-btn")) {

            const id = e.target.dataset.id;

            if (!confirm("本当に削除しますか？")) {
                return;
            }

            fetch(`/admin/delete/${id}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    "Content-Type": "application/json",
                }
            })
            .then(response => {
                if (response.ok) {
                    alert("削除しました。");
                    location.reload(); // 画面リロード
                } else {
                    alert("削除に失敗しました。");
                }
            })
            .catch(() => {
                alert("通信エラーが発生しました。");
            });
        }
    });
});
