document.addEventListener("DOMContentLoaded", () => {
  const commentsList = document.getElementById("comments-list");
  const form = document.getElementById("comment-form");

  const api = async (url, data, msg) => {
    try {
      const fd = new FormData();
      Object.keys(data).forEach((k) => fd.append(k, data[k]));
      const res = await fetch(url, { method: "POST", body: fd });
      const r = await res.json();
      if (res.ok && r.success) {
        alert(msg);
        load();
        return true;
      }
      alert(r.message || "Error");
      return false;
    } catch {
      alert("Koneksi gagal");
      return false;
    }
  };

  const render = (c) => {
    const d = new Date(c.timestamp);
    commentsList.insertAdjacentHTML(
      "afterbegin",
      `
      <div class="card p-3 mb-3" data-id="${c.id}">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p><strong>${
              c.name
            }</strong> - <small>${d.toLocaleString()}</small></p>
            <p class="comment-content">${c.text}</p>
          </div>
          <div class="dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">Opsi</button>
            <ul class="dropdown-menu">
              <li><a href="#" class="dropdown-item action-btn" data-id="${
                c.id
              }" data-action="edit">Edit</a></li>
              <li><a href="#" class="dropdown-item action-btn" data-id="${
                c.id
              }" data-action="delete">Hapus</a></li>
            </ul>
          </div>
        </div>
      </div>
    `
    );
  };

  const load = async () => {
    try {
      const res = await fetch("fetch_comments.php");
      const data = await res.json();
      commentsList.innerHTML = "";
      data.forEach(render);
    } catch {
      commentsList.innerHTML =
        '<p class="text-danger">Gagal memuat komentar.</p>';
    }
  };

  form?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const nama = form.nama.value,
      komentar = form["komentar-text"].value;
    if (
      await api("submit_comment.php", { nama, komentar }, "Komentar terkirim")
    )
      form.reset();
  });

  commentsList.addEventListener("click", async (e) => {
    const t = e.target;
    if (!t.classList.contains("action-btn")) return;
    e.preventDefault();
    const id = t.dataset.id,
      act = t.dataset.action;
    if (act === "edit") {
      const el = t.closest(".card").querySelector(".comment-content");
      const txt = prompt("Edit Komentar:", el.textContent.trim());
      if (txt && txt.trim() != el.textContent.trim())
        api(
          "update_comment.php",
          { id, new_text: txt.trim() },
          "Komentar diupdate"
        );
    } else if (act === "delete" && confirm("Yakin hapus?"))
      api("delete_comment.php", { id }, "Komentar dihapus");
  });

  load();
});
