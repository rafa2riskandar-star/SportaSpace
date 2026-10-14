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

  var favorites = [];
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
    var button = document.getElementById("btn-search");
    var sportSelect = document.getElementById("filter-sport");
    var citySelect = document.getElementById("filter-city");
    var dateInput = document.getElementById("filter-date");
    var grid = document.getElementById("court-grid");

    if (!button || !sportSelect || !citySelect || !dateInput || !grid) {
      return;
    }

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

  initHeaderFavorites();
  initFavoriteButtons();
  initSearchFilter();
})();