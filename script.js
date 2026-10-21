(function () {
  "use strict";

  function el(tag, props, children) {
    var node = document.createElement(tag);

    Object.keys(props || {}).forEach(function (key) {
      if (key === "className") {
        node.className = props[key];
      } else if (key === "text") {
        node.textContent = props[key];
      } else {
        node.setAttribute(key, props[key]);
      }
    });

    (children || []).forEach(function (child) {
      node.appendChild(child);
    });

    return node;
  }

  var toastRegion = null;
  var toastIcons = {
    success: "✓",
    error: "✕",
    warning: "!",
    info: "i"
  };

  function getToastRegion() {
    if (toastRegion && document.body.contains(toastRegion)) {
      return toastRegion;
    }

    toastRegion = el("div", {
      className: "toast-region",
      role: "region",
      "aria-live": "polite",
      "aria-label": "Notifikasi"
    });

    document.body.appendChild(toastRegion);
    return toastRegion;
  }

  function showToast(message, type) {
    type = type || "info";

    var region = getToastRegion();

    while (region.children.length >= 4) {
      region.removeChild(region.firstElementChild);
    }

    var toast = el("div", {
      className: "toast toast-" + type,
      role: type === "error" ? "alert" : "status"
    });

    var icon = el("span", {
      className: "toast-icon",
      "aria-hidden": "true",
      text: toastIcons[type] || toastIcons.info
    });

    var messageText = el("p", {
      className: "toast-message",
      text: message
    });

    var closeButton = el("button", {
      className: "toast-close",
      type: "button",
      "aria-label": "Tutup notifikasi",
      text: "×"
    });

    closeButton.addEventListener("click", function () {
      if (toast.parentNode) {
        toast.parentNode.removeChild(toast);
      }
    });

    toast.appendChild(icon);
    toast.appendChild(messageText);
    toast.appendChild(closeButton);
    region.appendChild(toast);
    toast.classList.add("is-visible");

    return toast;
  }

  window.showToast = showToast;

  
  function readStoredValue(key, fallback) {
    try {
      var value = localStorage.getItem(key);
      return value === null ? fallback : JSON.parse(value);
    } catch (error) {
      return fallback;
    }
  }

  function writeStoredValue(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (error) {
      showToast("Browser tidak dapat menyimpan data lokal.", "warning");
    }
  }

  var favorites = readStoredValue("sportaspace_favorites", []);
  if (!Array.isArray(favorites)) {
    favorites = [];
  }
  var favCountEl = null;
  var favButtonEl = null;

  function isFavorite(name) {
    return favorites.indexOf(name) !== -1;
  }

  function renderFavCount() {
    if (!favCountEl) {
      return;
    }

    favCountEl.textContent = String(favorites.length);
    favCountEl.classList.toggle("is-empty", favorites.length === 0);

    if (favButtonEl) {
      favButtonEl.setAttribute(
        "aria-label",
        "Lapangan favorit, " + favorites.length + " tersimpan"
      );
    }
  }

  function setFavorite(card, name, value) {
    var button = card.querySelector(".fav-btn");
    var index = favorites.indexOf(name);

    if (value && index === -1) {
      favorites.push(name);
    }

    if (!value && index !== -1) {
      favorites.splice(index, 1);
    }

    if (button) {
      button.classList.toggle("is-active", value);
      button.setAttribute("aria-pressed", String(value));
      button.textContent = value ? "♥" : "♡";
    }

    writeStoredValue("sportaspace_favorites", favorites);
    renderFavCount();
  }

  function initFavoriteButtons() {
    var cards = document.querySelectorAll(".court-card");

    cards.forEach(function (card) {
      var heading = card.querySelector("h3");
      var image = card.querySelector(".court-image");

      if (!heading || !image) {
        return;
      }

      var name = heading.textContent.trim();
      var active = isFavorite(name);

      var button = el("button", {
        className: "fav-btn" + (active ? " is-active" : ""),
        type: "button",
        "aria-pressed": String(active),
        "aria-label": "Simpan " + name + " ke favorit",
        text: active ? "♥" : "♡"
      });

      button.addEventListener("click", function () {
        var nowActive = !isFavorite(name);
        setFavorite(card, name, nowActive);

        if (nowActive) {
          showToast(name + " ditambahkan ke favorit.", "success");
        } else {
          showToast(name + " dihapus dari favorit.", "info");
        }
      });

      image.appendChild(button);
    });
  }

  function initHeaderFavorites() {
    var authLink = document.querySelector(".nav-auth");

    if (!authLink || !authLink.parentNode) {
      return;
    }

    favCountEl = el("span", {
      className: "fav-count",
      text: "0"
    });

    favButtonEl = el("button", {
      className: "fav-toggle",
      type: "button",
      "aria-label": "Lapangan favorit"
    }, [
      el("span", {
        "aria-hidden": "true",
        text: "♥"
      }),
      favCountEl
    ]);

    favButtonEl.addEventListener("click", function () {
      if (favorites.length === 0) {
        showToast(
          "Belum ada lapangan favorit. Tekan ikon ♡ pada kartu lapangan.",
          "warning"
        );
      } else {
        showToast("Favoritmu: " + favorites.join(", ") + ".", "info");
      }
    });

    var wrap = el("div", {
      className: "nav-actions"
    });

    authLink.parentNode.insertBefore(wrap, authLink);
    wrap.appendChild(favButtonEl);
    wrap.appendChild(authLink);
    renderFavCount();
  }

  function formatDate(value) {
    if (!value) {
      return "";
    }

    var parts = value.split("-");
    var date = new Date(
      Number(parts[0]),
      Number(parts[1]) - 1,
      Number(parts[2])
    );

    return date.toLocaleDateString("id-ID", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric"
    });
  }

  function initSearchFilter() {
    var button = document.getElementById("btn-search") || document.querySelector(".search-btn");
    var sportSelect = document.getElementById("filter-sport");
    var citySelect = document.getElementById("filter-city");
    var dateInput = document.getElementById("filter-date");
    var grid = document.getElementById("court-grid");

    if (!button || !sportSelect || !citySelect || !dateInput || !grid) {
      return;
    }

    var savedFilters = readStoredValue("sportaspace_filters", null);
    if (savedFilters) {
      if (Array.from(sportSelect.options).some(function (option) { return option.value === savedFilters.sport; })) {
        sportSelect.value = savedFilters.sport;
      }
      if (Array.from(citySelect.options).some(function (option) { return option.value === savedFilters.city; })) {
        citySelect.value = savedFilters.city;
      }
      if (savedFilters.date) {
        dateInput.value = savedFilters.date;
      }
    }

    function saveFilters() {
      writeStoredValue("sportaspace_filters", {
        sport: sportSelect.value,
        city: citySelect.value,
        date: dateInput.value
      });
    }

    // Event change menjaga pilihan pencarian tetap tersimpan walau halaman dimuat ulang.
    sportSelect.addEventListener("change", saveFilters);
    citySelect.addEventListener("change", saveFilters);
    dateInput.addEventListener("change", saveFilters);

    var summary = null;
    var emptyState = null;

    function clearDynamic() {
      if (summary && summary.parentNode) {
        summary.parentNode.removeChild(summary);
      }

      if (emptyState && emptyState.parentNode) {
        emptyState.parentNode.removeChild(emptyState);
      }

      summary = null;
      emptyState = null;
    }

    function resetFilter() {
      clearDynamic();
      sportSelect.value = "all";
      saveFilters();

      grid.querySelectorAll(".court-card").forEach(function (card) {
        card.hidden = false;
      });

      showToast("Filter direset. Menampilkan semua lapangan.", "info");
    }

    button.addEventListener("click", function (event) {
      event.preventDefault();

      if (!dateInput.value) {
        dateInput.focus();
        showToast("Pilih tanggal bermain terlebih dahulu.", "error");
        return;
      }

      saveFilters();
      var sport = sportSelect.value;
      var city = citySelect.value;
      var found = 0;

      clearDynamic();

      grid.querySelectorAll(".court-card").forEach(function (card) {
        var sportOk =
          sport === "all" || card.dataset.sport === sport;

        var locationElement = card.querySelector(".court-location");
        var locationText = locationElement
          ? locationElement.textContent
          : "";

        var cityOk = locationText.indexOf(city) !== -1;
        var show = sportOk && cityOk;

        card.hidden = !show;

        if (show) {
          found++;
        }
      });

      var sportLabel =
        sportSelect.options[sportSelect.selectedIndex].text;

      var resetButton = el("button", {
        className: "link-btn",
        type: "button",
        text: "Reset filter"
      });

      resetButton.addEventListener("click", resetFilter);

      summary = el("div", {
        className: "result-summary",
        role: "status"
      }, [
        el("p", {}, [
          el("strong", {
            text: found + " lapangan"
          }),
          document.createTextNode(
            " ditemukan — " +
            sportLabel +
            " di " +
            city +
            ", " +
            formatDate(dateInput.value) +
            "."
          )
        ]),
        resetButton
      ]);

      grid.parentNode.insertBefore(summary, grid);

      if (found === 0) {
        emptyState = el("div", {
          className: "empty-state"
        }, [
          el("strong", {
            text: "Belum ada lapangan yang cocok"
          }),
          el("p", {
            text: "Coba ganti cabang olahraga atau kota, atau lihat seluruh pilihan di katalog."
          }),
          el("a", {
            className: "btn btn-primary btn-small",
            href: "katalog.html",
            text: "Buka Katalog"
          })
        ]);

        grid.appendChild(emptyState);

        showToast(
          "Tidak ada lapangan yang cocok dengan pencarianmu.",
          "warning"
        );
      } else {
        showToast(
          found +
          " lapangan ditemukan untuk " +
          formatDate(dateInput.value) +
          ".",
          "success"
        );
      }
    });
  }


  // Mengubah format tanggal menjadi tanggal Indonesia untuk halaman pemesanan.
  function initBookingPage() {
    var schedule = document.getElementById("time-slots");
    var dateInput = document.getElementById("booking-date");
    var nextLink = document.getElementById("booking-next");

    if (!schedule || !dateInput || !nextLink) {
      return;
    }

    var savedBooking = readStoredValue("sportaspace_booking", {});
    if (savedBooking.date) {
      dateInput.value = savedBooking.date;
    }

    function saveBookingDate() {
      var booking = readStoredValue("sportaspace_booking", {});
      booking.date = dateInput.value;
      booking.time = booking.time || "16:00 - 17:00";
      writeStoredValue("sportaspace_booking", booking);
      showToast("Tanggal pemesanan diperbarui.", "info");
    }

    dateInput.addEventListener("change", saveBookingDate);

    function selectSlot(slotElement) {
      if (slotElement.classList.contains("busy") || slotElement.disabled) {
        showToast("Slot tersebut sudah dibooking. Pilih waktu lain.", "warning");
        return;
      }

      schedule.querySelectorAll(".time-slot").forEach(function (slot) {
        slot.classList.remove("selected");
        var label = slot.querySelector("small");
        if (label && !slot.classList.contains("busy")) {
          label.textContent = "Tersedia";
        }
      });

      slotElement.classList.add("selected");
      var selectedLabel = slotElement.querySelector("small");
      if (selectedLabel) {
        selectedLabel.textContent = "Pilihan Anda";
      }

      var selectedTime = slotElement.dataset.time || slotElement.childNodes[0].textContent.trim();
      var booking = readStoredValue("sportaspace_booking", {});
      booking.date = dateInput.value;
      booking.time = selectedTime;
      writeStoredValue("sportaspace_booking", booking);
      showToast("Jadwal " + selectedTime + " dipilih.", "success");
    }

    function bindExistingSlots() {
      schedule.querySelectorAll(".time-slot").forEach(function (slot) {
        slot.setAttribute("role", "button");
        if (!slot.classList.contains("busy")) {
          slot.setAttribute("tabindex", "0");
          slot.addEventListener("click", function () {
            selectSlot(slot);
          });
          slot.addEventListener("keydown", function (event) {
            if (event.key === "Enter" || event.key === " ") {
              event.preventDefault();
              selectSlot(slot);
            }
          });
        } else {
          slot.setAttribute("aria-disabled", "true");
        }
        slot.addEventListener("mouseover", function () {
          if (!slot.classList.contains("busy")) {
            slot.title = "Klik untuk memilih jadwal ini";
          }
        });
      });
    }

    function renderSlots(slots) {
      while (schedule.firstChild) {
        schedule.removeChild(schedule.firstChild);
      }

      var booking = readStoredValue("sportaspace_booking", {});
      var preferredTime = booking.time || "16:00 - 17:00";
      var preferredIsAvailable = slots.some(function (slot) {
        return slot.available && slot.time === preferredTime;
      });
      var defaultTime = preferredIsAvailable
        ? preferredTime
        : ((slots.find(function (slot) { return slot.available; }) || {}).time || "");

      slots.forEach(function (slotData) {
        var selected = slotData.available && slotData.time === defaultTime;
        var classes = "time-slot";
        if (!slotData.available) classes += " busy";
        if (selected) classes += " selected";

        var slotButton = el("button", {
          className: classes,
          type: "button",
          "data-time": slotData.time,
          text: slotData.time
        }, [
          el("small", {
            text: slotData.available ? (selected ? "Pilihan Anda" : "Tersedia") : "Sudah Dibooking"
          })
        ]);

        if (!slotData.available) {
          slotButton.disabled = true;
          slotButton.setAttribute("aria-disabled", "true");
        } else {
          slotButton.addEventListener("click", function () {
            selectSlot(slotButton);
          });
          slotButton.addEventListener("mouseover", function () {
            slotButton.title = "Klik untuk memilih jadwal ini";
          });
        }
        schedule.appendChild(slotButton);
      });

      var selectedSlot = schedule.querySelector(".time-slot.selected");
      if (selectedSlot) {
        var selectedTime = selectedSlot.dataset.time;
        var currentBooking = readStoredValue("sportaspace_booking", {});
        currentBooking.date = dateInput.value;
        currentBooking.time = selectedTime;
        writeStoredValue("sportaspace_booking", currentBooking);
      }
    }

    // Fetch memuat daftar jadwal dari berkas JSON lokal; jalankan melalui Laragon/localhost.
    async function loadSchedule() {
      try {
        var response = await fetch("data/jadwal.json", { cache: "no-store" });
        if (!response.ok) {
          throw new Error("Data jadwal tidak dapat dimuat.");
        }
        var data = await response.json();
        if (!Array.isArray(data)) {
          throw new Error("Format data jadwal tidak sesuai.");
        }
        renderSlots(data);
        showToast("Jadwal berhasil dimuat.", "success");
      } catch (error) {
        // Tampilan jadwal HTML yang sudah ada tetap menjadi fallback jika Fetch gagal.
        bindExistingSlots();
        showToast("Jadwal bawaan digunakan. Buka project melalui Laragon agar Fetch dapat membaca data lokal.", "warning");
      }
    }

    bindExistingSlots();
    loadSchedule();

    // Prompt dan confirm digunakan sebagai konfirmasi sebelum menuju pembayaran.
    nextLink.addEventListener("click", function (event) {
      event.preventDefault();
      if (!dateInput.value) {
        alert("Silakan pilih tanggal pemesanan terlebih dahulu.");
        dateInput.focus();
        return;
      }

      var selectedSlot = schedule.querySelector(".time-slot.selected");
      if (!selectedSlot) {
        alert("Silakan pilih jadwal yang masih tersedia.");
        return;
      }

      var currentBooking = readStoredValue("sportaspace_booking", {});
      var defaultNote = currentBooking.note || "";
      var note = prompt("Catatan pemesanan (opsional). Kosongkan jika tidak ada:", defaultNote);
      if (note === null) {
        showToast("Pemesanan dibatalkan.", "info");
        return;
      }

      var selectedTime = selectedSlot.dataset.time || selectedSlot.childNodes[0].textContent.trim();
      var confirmation = confirm(
        "Lanjut ke pembayaran untuk tanggal " + formatDate(dateInput.value) +
        " pada pukul " + selectedTime + "?"
      );
      if (!confirmation) {
        showToast("Silakan periksa kembali jadwal pemesanan.", "info");
        return;
      }

      currentBooking.date = dateInput.value;
      currentBooking.time = selectedTime;
      currentBooking.note = note.trim();
      writeStoredValue("sportaspace_booking", currentBooking);
      window.location.href = nextLink.href;
    });
  }

  // Menampilkan data booking tersimpan dan menyimulasikan pembayaran dengan Promise.
  function initPaymentPage() {
    var paymentButton = document.getElementById("btn-pay-now");
    if (!paymentButton) {
      return;
    }

    var booking = readStoredValue("sportaspace_booking", {});
    var facts = document.querySelectorAll(".payment-facts strong");
    if (booking.date && facts[0]) {
      facts[0].textContent = formatDate(booking.date);
    }
    if (booking.time && facts[1]) {
      facts[1].textContent = booking.time + " WIB";
    }
    if (booking.note) {
      var noteSummary = el("p", {
        className: "filter-note",
        text: "Catatan pemesanan: " + booking.note
      });
      var paymentCourtPanel = document.querySelector(".payment-main .panel");
      if (paymentCourtPanel) {
        paymentCourtPanel.appendChild(noteSummary);
      }
    }

    var methods = document.querySelectorAll('input[name="paymentMethod"]');
    var previousPayment = readStoredValue("sportaspace_last_payment", null);
    var paymentCompleted = Boolean(
      previousPayment &&
      previousPayment.status === "berhasil (simulasi)" &&
      previousPayment.date === (booking.date || "") &&
      previousPayment.time === (booking.time || "")
    );
    if (paymentCompleted) {
      paymentButton.textContent = "Pembayaran Berhasil ✓";
      paymentButton.dataset.completed = "true";
      var existingNote = document.getElementById("payment-note");
      if (existingNote) {
        existingNote.textContent = "Status: pembayaran berhasil (simulasi). Tidak ada uang sungguhan yang diproses.";
      }
    }

    var savedMethod = readStoredValue("sportaspace_payment_method", "bank");
    methods.forEach(function (method) {
      if (method.value === savedMethod) {
        method.checked = true;
      }
      method.addEventListener("change", function () {
        writeStoredValue("sportaspace_payment_method", method.value);
        var label = method.closest(".payment-option");
        var methodName = label && label.querySelector("strong")
          ? label.querySelector("strong").textContent.trim()
          : method.value;
        showToast("Metode pembayaran dipilih: " + methodName + ".", "info");
      });
    });

    paymentButton.addEventListener("click", function () {
      if (paymentButton.dataset.completed === "true") {
        showToast("Pembayaran untuk jadwal ini sudah disimulasikan berhasil.", "info");
        return;
      }

      var selectedMethod = document.querySelector('input[name="paymentMethod"]:checked');
      if (!selectedMethod) {
        alert("Pilih metode pembayaran terlebih dahulu.");
        return;
      }

      var confirmed = confirm("Lanjutkan simulasi pembayaran sebesar Rp 155.000?");
      if (!confirmed) {
        showToast("Pembayaran belum dijalankan.", "info");
        return;
      }

      var originalText = "Bayar Sekarang";
      paymentButton.disabled = true;
      paymentButton.textContent = "Memproses pembayaran...";
      showToast("Pembayaran sedang diproses secara simulasi.", "info");

      // Promise mensimulasikan operasi asynchronous tanpa memproses uang sungguhan.
      new Promise(function (resolve, reject) {
        window.setTimeout(function () {
          if (!selectedMethod.value) {
            reject(new Error("Metode pembayaran belum dipilih."));
          } else {
            var label = selectedMethod.closest(".payment-option");
            var methodName = label && label.querySelector("strong")
              ? label.querySelector("strong").textContent.trim()
              : selectedMethod.value;
            resolve({ method: selectedMethod.value, methodName: methodName });
          }
        }, 900);
      }).then(function (result) {
        writeStoredValue("sportaspace_last_payment", {
          status: "berhasil (simulasi)",
          method: result.method,
          methodName: result.methodName,
          date: booking.date || "",
          time: booking.time || "",
          total: 155000,
          processedAt: new Date().toISOString()
        });
        var note = document.getElementById("payment-note");
        if (note) {
          note.textContent = "Status: pembayaran berhasil (simulasi). Tidak ada uang sungguhan yang diproses.";
        }
        paymentButton.textContent = "Pembayaran Berhasil ✓";
        paymentButton.dataset.completed = "true";
        showToast("Pembayaran simulasi berhasil melalui " + result.methodName + ".", "success");
        alert("Pembayaran berhasil! Ini hanya simulasi SportaSpace.");
      }).catch(function (error) {
        showToast(error.message || "Pembayaran gagal diproses.", "error");
        alert("Pembayaran simulasi gagal. Silakan coba lagi.");
      }).finally(function () {
        paymentButton.disabled = false;
        if (paymentButton.textContent === "Memproses pembayaran...") {
          paymentButton.textContent = originalText;
        }
      });
    });
  }

  // Event submit memeriksa kata sandi dan menyimpan profil demo, tanpa menyimpan password.
  function initRegisterForm() {
    var form = document.querySelector("#view-register form");
    if (!form) {
      return;
    }

    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var fields = form.querySelectorAll("input");
      var fullName = fields[0].value.trim();
      var email = fields[1].value.trim();
      var password = fields[2].value;
      var confirmation = fields[3].value;
      var phone = fields[4].value.trim();

      if (password !== confirmation) {
        alert("Konfirmasi kata sandi tidak sama. Periksa kembali isian Anda.");
        fields[3].focus();
        return;
      }

      writeStoredValue("sportaspace_profile", {
        name: fullName,
        email: email,
        phone: phone
      });
      alert("Pendaftaran simulasi berhasil, " + fullName + "! Profil disimpan di browser tanpa menyimpan kata sandi.");
      window.location.href = "index.html";
    });
  }

  // Event submit pada halaman login memberi tahu pengguna bahwa backend belum tersedia.
  function initLoginForm() {
    var form = document.querySelector("#view-login form");
    if (!form) {
      return;
    }

    form.addEventListener("submit", function (event) {
      event.preventDefault();
      showToast("Login masih berupa prototype dan belum terhubung ke backend.", "warning");
    });
  }

  // Event keydown memungkinkan notifikasi ditutup dengan tombol Escape.
  function initKeyboardEvents() {
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && toastRegion && toastRegion.firstElementChild) {
        toastRegion.removeChild(toastRegion.firstElementChild);
      }
    });
  }


  initHeaderFavorites();
  initFavoriteButtons();
  initSearchFilter();
  initBookingPage();
  initPaymentPage();
  initRegisterForm();
  initLoginForm();
  initKeyboardEvents();
})();