document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formPendaftaran");
    const modalElement = document.getElementById("konfirmasiModal");
    const summary = document.getElementById("ringkasanData");
    const finalButton = document.getElementById("btnKirimFinal");

    if (!form || !modalElement || !summary || !finalButton) {
        console.error("Elemen formulir atau modal tidak ditemukan.");
        return;
    }

    const modal = new bootstrap.Modal(modalElement);
    let konfirmasiDisetujui = false;

    const nisn = document.getElementById("nisn");
    const noHp = document.getElementById("no_hp");
    const jurusan = document.getElementById("jurusan");

    // EVENT oninput: hanya menerima angka untuk NISN dan nomor HP.
    [nisn, noHp].forEach(function (input) {
        input.addEventListener("input", function () {
            input.value = input.value.replace(/\D/g, "");
            input.classList.remove("is-invalid");
        });
    });

    // EVENT onkeyup: memeriksa panjang NISN setelah tombol keyboard dilepas.
    nisn.addEventListener("keyup", function () {
        if (nisn.value.length === 10) {
            nisn.classList.remove("is-invalid");
        } else {
            nisn.classList.add("is-invalid");
        }
    });

    // EVENT onchange: memeriksa pilihan jurusan.
    jurusan.addEventListener("change", function () {
        jurusan.classList.toggle("is-invalid", jurusan.value === "");
    });

    // Memeriksa seluruh data sebelum konfirmasi.
    function validasiFormulir() {
        let valid = true;

        form.querySelectorAll("input, select, textarea").forEach(function (field) {
            field.classList.remove("is-invalid");
        });

        const requiredFields = form.querySelectorAll(
            "input[required], select[required], textarea[required]"
        );

        requiredFields.forEach(function (field) {
            if (!field.value.trim() || !field.checkValidity()) {
                field.classList.add("is-invalid");
                valid = false;
            }
        });

        if (!/^\d{10}$/.test(nisn.value)) {
            nisn.classList.add("is-invalid");
            valid = false;
        }

        if (!/^\d{1,15}$/.test(noHp.value)) {
            noHp.classList.add("is-invalid");
            valid = false;
        }

        const jenisKelamin = form.querySelector(
            'input[name="jenis_kelamin"]:checked'
        );

        if (!jenisKelamin) {
            valid = false;
            alert("Silakan pilih jenis kelamin.");
        }

        if (!valid) {
            const firstInvalid = form.querySelector(".is-invalid");
            if (firstInvalid) {
                firstInvalid.focus();
                firstInvalid.scrollIntoView({
                    behavior: "smooth",
                    block: "center"
                });
            }
        }

        return valid;
    }

    // Menampilkan ringkasan data di modal.
    function tampilkanRingkasan() {
        const data = [
            ["Nama Lengkap", document.getElementById("nama_lengkap").value],
            ["NISN", nisn.value],
            ["Tempat Lahir", document.getElementById("tempat_lahir").value],
            ["Tanggal Lahir", document.getElementById("tanggal_lahir").value],
            [
                "Jenis Kelamin",
                form.querySelector('input[name="jenis_kelamin"]:checked').value
            ],
            ["Alamat", document.getElementById("alamat").value],
            ["Asal Sekolah", document.getElementById("asal_sekolah").value],
            ["Nomor HP", noHp.value],
            ["Jurusan", jurusan.options[jurusan.selectedIndex].text]
        ];

        summary.innerHTML = "";

        data.forEach(function (item) {
            const wrapper = document.createElement("div");
            wrapper.className = "summary-item";

            const label = document.createElement("small");
            label.textContent = item[0];

            const value = document.createElement("strong");
            value.textContent = item[1];

            wrapper.appendChild(label);
            wrapper.appendChild(value);
            summary.appendChild(wrapper);
        });
    }

    // EVENT onsubmit: validasi dan tampilkan modal konfirmasi.
    form.addEventListener("submit", function (event) {
        if (konfirmasiDisetujui) {
            return;
        }

        event.preventDefault();

        if (!validasiFormulir()) {
            return;
        }

        tampilkanRingkasan();
        modal.show();
    });

    // EVENT onclick: tombol persetujuan mengirim formulir.
    finalButton.addEventListener("click", function () {
        if (!validasiFormulir()) {
            modal.hide();
            return;
        }

        konfirmasiDisetujui = true;
        modal.hide();
        form.requestSubmit();
    });
});
