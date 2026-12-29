/**
 * Organization overview (design pilot). The record page and the shared helpers are in cx-shell.js.
 *
 * Filters, search, sort, view and paging update from the embedded index and card
 * templates. The form still works as a GET request when JavaScript is off.
 * Below 1024px the sidebar is a dialog: Close and Escape restore the previous
 * choices, Clear all clears the draft, and Show N results applies them.
 */
(function () {
  "use strict";

  // Shared helpers and the whole record page behaviour live in fides-community-tools-tiles/assets/cx-shell.js.
  var cx = window.FidesCx;
  if (!cx) return;
  var WIDE = cx.WIDE;
  var onReady = cx.onReady;
  var visible = cx.visible;
  var trapFocus = cx.trapFocus;
  var logoFallbacks = cx.logoFallbacks;
  var GROUPS = ["role", "country", "sector", "cert"];

  // Sub option disclosures show how many sub options are still visible; none left hides the disclosure.
  function syncSubs(scope) {
    Array.prototype.forEach.call(scope.querySelectorAll("[data-cx-suboptions]"), function (details) {
      var n = details.querySelectorAll(".fides-cx-option:not([hidden])").length;
      Array.prototype.forEach.call(details.querySelectorAll("[data-cx-sub-count]"), function (el) { el.textContent = String(n); });
      details.hidden = n === 0;
    });
  }
  var SORT_KEY = "fides-org-sort-v3";

  function cssEscape(value) {
    if (window.CSS && CSS.escape) return CSS.escape(value);
    return String(value).replace(/"/g, "");
  }

  function initOverview(root) {
    var form = root.querySelector("[data-cx-form]");
    if (!form) return;
    var panel = form.querySelector("[data-cx-filters]");
    syncSubs(form);
    var index = { pageSize: 18, items: [] };
    var indexEl = root.querySelector("[data-cx-index]");
    try {
      index = JSON.parse(indexEl ? indexEl.textContent : "{}") || index;
    } catch (e) { /* keep the empty index */ }
    if (!index.items) index.items = [];
    var snapshot = null;
    var panelOpen = false;
    var cardsTpl = root.querySelector("[data-cx-cards]");
    var partsTpl = root.querySelector("[data-cx-parts]");
    var sortField = form.querySelector("[data-cx-sort]");
    var basePath = (form.getAttribute("action") || location.pathname).split("?")[0];

    function checkboxes() {
      return Array.prototype.slice.call(form.querySelectorAll("input[data-cx-filter]"));
    }

    function selection() {
      var out = {};
      checkboxes().forEach(function (box) {
        var group = box.getAttribute("data-cx-filter");
        out[group] = out[group] || [];
        if (box.checked) out[group].push(box.value);
      });
      return out;
    }

    function queryText() {
      return ((form.querySelector("[name=q]") || {}).value || "").trim().toLowerCase();
    }

    function matches(row, sel, skip, q) {
      if (q && (row.hay || "").indexOf(q) === -1) return false;
      for (var group in sel) {
        if (!sel[group].length || group === skip) continue;
        var own = row[group] || [];
        if (!sel[group].some(function (value) { return own.indexOf(value) !== -1; })) return false;
      }
      return true;
    }

    function updateDraft() {
      var sel = selection();
      var q = queryText();
      var total = index.items.filter(function (row) { return matches(row, sel, "", q); }).length;
      var countEl = form.querySelector("[data-cx-draft-count]");
      if (countEl) countEl.textContent = String(total);
      var one = form.querySelector("[data-cx-word-one]");
      var many = form.querySelector("[data-cx-word-many]");
      if (one && many) {
        one.hidden = total !== 1;
        many.hidden = total === 1;
      }
      checkboxes().forEach(function (box) {
        var group = box.getAttribute("data-cx-filter");
        var n = index.items.filter(function (row) {
          return matches(row, sel, group, q) && (row[group] || []).indexOf(box.value) !== -1;
        }).length;
        var label = box.closest(".fides-cx-option");
        var count = label && label.querySelector("[data-cx-option-count] span");
        if (count) count.textContent = String(n);
        if (label) label.hidden = n === 0 && !box.checked;
      });
      syncSubs(form);
    }

    function urlFor(st) {
      var params = new URLSearchParams();
      if (st.q) params.set("q", st.q);
      GROUPS.forEach(function (group) {
        var values = st.sel[group] || [];
        if (values.length) params.set(group, values.join(","));
      });
      if (st.sort && st.sort !== "updatedAt") params.set("sort", st.sort);
      if (st.view === "list") params.set("view", "list");
      if (st.page > 1) params.set("catalog_page", String(st.page));
      var query = params.toString().replace(/%2C/g, ",");
      return basePath + (query ? "?" + query : "");
    }

    function formState(page) {
      var data = new FormData(form);
      var sel = selection();
      GROUPS.forEach(function (group) { sel[group] = sel[group] || []; });
      return {
        q: (data.get("q") || "").toString().trim(),
        sel: sel,
        sort: (data.get("sort") || "updatedAt").toString(),
        view: data.get("view") === "list" ? "list" : "grid",
        page: Math.max(1, parseInt(page, 10) || 1)
      };
    }

    function part(name) {
      return partsTpl && partsTpl.content ? partsTpl.content.querySelector('[data-cx-part="' + name + '"]') : null;
    }

    function esc(text) {
      return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    }

    function canRenderLocal() {
      return !!(cardsTpl && cardsTpl.content && part("many") && index.items && index.pageSize);
    }

    function pagination(st, page, pages) {
      if (pages < 2 || !part("pages")) return "";
      function link(target) {
        return esc(urlFor({ q: st.q, sel: st.sel, sort: st.sort, view: st.view, page: target }));
      }
      var html = '<nav class="fides-cx-pagination" aria-label="' + esc(part("pages").textContent) + '"><ul>';
      if (page > 1) html += '<li><a class="fides-cx-pagination__edge" href="' + link(page - 1) + '" rel="prev">' + part("prev").innerHTML + "</a></li>";
      var numbers = [1, page - 1, page, page + 1, pages].filter(function (n, i, all) {
        return n >= 1 && n <= pages && all.indexOf(n) === i;
      }).sort(function (a, b) { return a - b; });
      var last = 0;
      numbers.forEach(function (n) {
        if (last && n > last + 1) html += '<li class="fides-cx-pagination__gap" aria-hidden="true">…</li>';
        html += n === page
          ? '<li><span class="fides-cx-pagination__page is-current" aria-current="page" data-no-translation>' + n + "</span></li>"
          : '<li><a class="fides-cx-pagination__page" href="' + link(n) + '" data-no-translation>' + n + "</a></li>";
        last = n;
      });
      if (page < pages) html += '<li><a class="fides-cx-pagination__edge" href="' + link(page + 1) + '" rel="next">' + part("next").innerHTML + "</a></li>";
      return html + "</ul></nav>";
    }

    function swap(name, html, hidden) {
      var el = root.querySelector('[data-cx-swap="' + name + '"]');
      if (!el) return;
      el.innerHTML = html;
      el.hidden = !!hidden;
    }

    function announce() {
      var live = root.querySelector("[data-cx-live]");
      var count = root.querySelector("[data-cx-count]");
      if (!live || !count) return;
      live.textContent = "";
      window.setTimeout(function () {
        live.textContent = count.textContent.replace(/\s+/g, " ").trim();
      }, 50);
    }

    function settle(opts, active) {
      if ((!active || active === document.body || !root.contains(active) || !visible(active)) && opts.focus) {
        var target = typeof opts.focus === "function" ? opts.focus() : opts.focus;
        if (target && visible(target)) target.focus({ preventScroll: true });
        else {
          var count = root.querySelector("[data-cx-count]");
          if (count) count.focus({ preventScroll: true });
        }
      }
      if (opts.scrollToResults) {
        var top = root.querySelector(".fides-cx-results");
        var y = top ? top.getBoundingClientRect().top : 0;
        if (y < 0) window.scrollTo({ top: window.scrollY + y - 16, behavior: "instant" });
      }
      announce();
    }

    function renderLocal(st, opts) {
      var active = document.activeElement;
      var sel = st.sel;
      var q = st.q.trim().toLowerCase();
      var activeCount = 0;
      GROUPS.forEach(function (group) { activeCount += (sel[group] || []).length; });
      var sort = st.sort;
      var rows = index.items.filter(function (values) { return matches(values, sel, "", q); });
      rows.sort(function (a, b) {
        var left = a._ && a._.rank ? a._.rank[sort] : 0;
        var right = b._ && b._.rank ? b._.rank[sort] : 0;
        return left - right;
      });
      var size = index.pageSize || 18;
      var total = rows.length;
      var pages = Math.max(1, Math.ceil(total / size));
      var page = Math.min(st.page, pages);
      var shown = rows.slice((page - 1) * size, page * size);
      var list = "";
      if (shown.length) {
        list += '<ul class="fides-cx-cards' + (st.view === "list" ? " fides-cx-cards--list" : "") + '">';
        if (st.view === "list" && part("head")) {
          var head = part("head").cloneNode(true);
          head.removeAttribute("data-cx-part");
          list += head.outerHTML;
        }
        shown.forEach(function (values, pos) {
          var id = values._ && values._.id ? values._.id : "";
          var tpl = cardsTpl.content.querySelector('[data-cx-card="' + cssEscape(id) + '"]');
          if (!tpl) return;
          var html = tpl.innerHTML;
          if (pos < 6) html = html.replace('loading="lazy"', 'loading="eager"');
          list += "<li>" + html + "</li>";
        });
        list += '</ul><div class="fides-cx-pager"><p class="fides-cx-range"><span>' + esc(part("showing").textContent) + '</span> <span data-no-translation>'
          + ((page - 1) * size + 1) + "–" + ((page - 1) * size + shown.length) + '</span> <span>' + esc(part("of").textContent) + '</span> <span data-no-translation>' + total + "</span></p>"
          + pagination(st, page, pages) + "</div>";
      } else if (part("empty")) {
        list += '<div class="fides-cx-state" role="status">' + part("empty").innerHTML;
        if ((activeCount > 0 || st.q !== "") && part("reset")) {
          var reset = { q: "", sel: {}, sort: sort, view: st.view, page: 1 };
          GROUPS.forEach(function (group) { reset.sel[group] = []; });
          list += '<p><a class="fides-cx-btn fides-cx-btn--outline" href="' + esc(urlFor(reset)) + '" data-cx-reset>' + esc(part("reset").textContent) + "</a></p>";
        }
        list += "</div>";
      }
      swap("list", list, false);
      if (part("one") && part("many")) {
        swap("count", '<span data-no-translation>' + total + '</span> <span>' + esc(part(total === 1 ? "one" : "many").textContent) + "</span>", false);
      }
      var issuers = 0;
      var wallets = 0;
      var rps = 0;
      rows.forEach(function (values) {
        if (values._ && values._.issuer) issuers++;
        if (values._ && values._.wallet) wallets++;
        if (values._ && values._.rp) rps++;
      });
      var kpiValues = { organizations: total, issuers: issuers, walletProviders: wallets, relyingParties: rps };
      Array.prototype.forEach.call(root.querySelectorAll("[data-cx-kpi]"), function (el) {
        var key = el.getAttribute("data-cx-kpi");
        if (Object.prototype.hasOwnProperty.call(kpiValues, key)) el.textContent = String(kpiValues[key]);
      });
      Array.prototype.forEach.call(form.querySelectorAll("[data-cx-group]"), function (groupEl) {
        var group = groupEl.getAttribute("data-cx-group");
        var any = false;
        Array.prototype.forEach.call(groupEl.querySelectorAll("input[data-cx-filter]"), function (box) {
          var n = index.items.filter(function (values) {
            return matches(values, sel, group, q) && (values[group] || []).indexOf(box.value) !== -1;
          }).length;
          var label = box.closest(".fides-cx-option");
          var count = label && label.querySelector("[data-cx-option-count] span");
          if (count) count.textContent = String(n);
          if (label) label.hidden = n === 0 && !box.checked;
          if (label && !label.hidden) any = true;
        });
        syncSubs(groupEl);
        groupEl.hidden = !any;
        var dot = groupEl.querySelector(".fides-cx-group__dot");
        if (dot) dot.hidden = !groupEl.querySelector("input[data-cx-filter]:checked");
      });
      var badge = form.querySelector("[data-cx-active-badge]");
      if (badge) {
        badge.hidden = activeCount === 0;
        var badgeNum = badge.querySelector("span");
        if (badgeNum) badgeNum.textContent = String(activeCount);
      }
      var clear = form.querySelector("[data-cx-clear]");
      if (clear) {
        var cleared = { q: st.q, sel: {}, sort: sort, view: st.view, page: 1 };
        GROUPS.forEach(function (group) { cleared.sel[group] = []; });
        clear.hidden = activeCount === 0;
        clear.setAttribute("href", urlFor(cleared));
      }
      var chips = "";
      GROUPS.forEach(function (group) {
        (sel[group] || []).forEach(function (value) {
          var box = form.querySelector('input[data-cx-filter="' + cssEscape(group) + '"][value="' + cssEscape(value) + '"]');
          var label = box ? (box.getAttribute("data-cx-label") || box.closest(".fides-cx-option").querySelector(".fides-cx-option__label").textContent) : value;
          var legend = box ? box.closest("fieldset").querySelector("legend").textContent : group;
          var next = { q: st.q, sel: {}, sort: sort, view: st.view, page: 1 };
          GROUPS.forEach(function (g) {
            next.sel[g] = g === group ? (sel[g] || []).filter(function (v) { return v !== value; }) : (sel[g] || []).slice();
          });
          chips += '<li><a class="fides-cx-chip" href="' + esc(urlFor(next)) + '" data-cx-chip="' + esc(group + ":" + value) + '"><span><span>'
            + esc(legend) + "</span>: <span>" + esc(label) + '</span></span><span aria-hidden="true" class="fides-cx-chip__x">×</span><span class="fides-ds-visually-hidden">'
            + esc(part("remove") ? part("remove").textContent : " (remove filter)") + "</span></a></li>";
        });
      });
      swap("chips", chips, chips === "");
      var badgeLabel = form.querySelector("[data-cx-active-badge] .fides-ds-visually-hidden");
      swap("mobile-active", activeCount > 0
        ? '<span aria-hidden="true">·</span> <span data-no-translation>' + activeCount + '</span><span class="fides-ds-visually-hidden">' + esc(badgeLabel ? badgeLabel.textContent : " active") + "</span>"
        : "", false);
      var sortOption = sortField && sortField.querySelector('option[value="' + cssEscape(sort) + '"]');
      swap("mobile-sort", esc(sortOption ? sortOption.textContent : sort), false);
      var check = root.querySelector('[data-cx-swap="sheet"] svg');
      Array.prototype.forEach.call(root.querySelectorAll("[data-cx-sort-option]"), function (link) {
        var value = link.getAttribute("data-cx-sort-option");
        var current = value === sort;
        link.setAttribute("href", urlFor({ q: st.q, sel: sel, sort: value, view: st.view, page: 1 }));
        link.classList.toggle("is-current", current);
        if (current) {
          link.setAttribute("aria-current", "true");
          if (check && link !== check.parentNode) link.appendChild(check);
        } else {
          link.removeAttribute("aria-current");
        }
      });
      Array.prototype.forEach.call(form.querySelectorAll("[data-cx-view]"), function (button) {
        button.setAttribute("aria-pressed", button.getAttribute("data-cx-view") === st.view ? "true" : "false");
      });
      logoFallbacks(root);
      settle(opts || {}, active);
    }

    function update(opts) {
      opts = opts || {};
      if (!canRenderLocal()) {
        form.submit();
        return;
      }
      var st = formState(opts.page);
      var url = urlFor(st);
      if (window.history.pushState && url !== location.pathname + location.search) {
        if (opts.replace && window.history.replaceState) window.history.replaceState({ cx: 1 }, "", url);
        else window.history.pushState({ cx: 1 }, "", url);
      }
      renderLocal(st, opts);
    }

    function applyUrl(href) {
      var url = new URL(href, location.href);
      var params = url.searchParams;
      var known = {};
      checkboxes().forEach(function (box) { known[box.getAttribute("data-cx-filter") + ":" + box.value] = true; });
      var wanted = {};
      var ok = true;
      GROUPS.forEach(function (group) {
        wanted[group] = params.has(group)
          ? params.get(group).split(",").map(function (v) { return v.trim(); }).filter(Boolean)
          : [];
        wanted[group].forEach(function (v) { if (!known[group + ":" + v]) ok = false; });
      });
      var sort = params.get("sort") || "updatedAt";
      if (!ok || !sortField || !sortField.querySelector('option[value="' + cssEscape(sort) + '"]')) return null;
      var page = parseInt(params.get("catalog_page") || "1", 10);
      var st = {
        q: (params.get("q") || "").trim(),
        sel: wanted,
        sort: sort,
        view: params.get("view") === "list" ? "list" : "grid",
        page: page > 0 ? page : 1
      };
      checkboxes().forEach(function (box) {
        box.checked = wanted[box.getAttribute("data-cx-filter")].indexOf(box.value) !== -1;
      });
      sortField.value = sort;
      var view = form.querySelector("[data-cx-view-input]");
      if (view) {
        view.value = st.view;
        view.disabled = st.view !== "list";
      }
      var search = form.querySelector("#fides-cx-search-input");
      if (search) search.value = st.q;
      return st;
    }

    function rememberSort(value) {
      try { window.localStorage.setItem(SORT_KEY, value); } catch (e) { /* private mode */ }
    }

    function savedSort() {
      try {
        var value = window.localStorage.getItem(SORT_KEY) || "";
        return sortField && value && sortField.querySelector('option[value="' + cssEscape(value) + '"]') ? value : "";
      } catch (e) {
        return "";
      }
    }

    function resetFilters(clearSearch) {
      checkboxes().forEach(function (box) { box.checked = false; });
      if (clearSearch) {
        var search = form.querySelector("#fides-cx-search-input");
        if (search) search.value = "";
      }
    }

    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var submitter = event.submitter;
      if (submitter && submitter.hasAttribute("data-cx-apply")) {
        closePanel(false);
        update({ focus: form.querySelector("[data-cx-open]") });
      } else {
        update({});
      }
    });

    form.addEventListener("change", function (event) {
      var target = event.target;
      if (!target || !target.matches) return;
      if (target.matches("input[data-cx-filter]")) {
        if (panelOpen) {
          updateDraft();
          return;
        }
        if (WIDE.matches) update({});
      } else if (target.matches("[data-cx-sort]")) {
        rememberSort(target.value);
        update({});
      }
    });

    var sortParam = new URLSearchParams(location.search).get("sort");
    if (sortParam === null && sortField) {
      var stored = savedSort();
      if (stored && stored !== sortField.value) {
        sortField.value = stored;
        update({ replace: true });
      }
    }

    Array.prototype.forEach.call(form.querySelectorAll("[data-cx-view]"), function (button) {
      button.addEventListener("click", function () {
        var input = form.querySelector("[data-cx-view-input]");
        if (!input) return;
        var next = button.getAttribute("data-cx-view");
        input.disabled = next !== "list";
        input.value = next === "list" ? "list" : "grid";
        var page = new URLSearchParams(location.search).get("catalog_page");
        update({ page: page });
      });
    });

    root.addEventListener("click", function (event) {
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      var el = event.target.closest && event.target.closest("[data-cx-chip], [data-cx-clear], [data-cx-reset], .fides-cx-pagination a, [data-cx-sort-option]");
      if (!el || !root.contains(el)) return;
      event.preventDefault();
      if (el.hasAttribute("data-cx-chip")) {
        var key = el.getAttribute("data-cx-chip") || "";
        var split = key.indexOf(":");
        var box = form.querySelector('input[data-cx-filter="' + cssEscape(key.slice(0, split)) + '"][value="' + cssEscape(key.slice(split + 1)) + '"]');
        if (box) box.checked = false;
        var items = Array.prototype.slice.call(root.querySelectorAll("[data-cx-chip]"));
        var pos = items.indexOf(el);
        update({
          focus: function () {
            var left = root.querySelectorAll("[data-cx-chip]");
            if (left.length) return left[Math.min(pos, left.length - 1)];
            return box && visible(box) ? box : null;
          }
        });
      } else if (el.hasAttribute("data-cx-clear") || el.hasAttribute("data-cx-reset")) {
        resetFilters(el.hasAttribute("data-cx-reset"));
        update({ page: "1", focus: function () { return form.querySelector("input[data-cx-filter]"); } });
      } else if (el.hasAttribute("data-cx-sort-option")) {
        var chosen = el.getAttribute("data-cx-sort-option");
        if (sortField) sortField.value = chosen;
        rememberSort(chosen);
        closeSheet();
        update({ focus: form.querySelector("[data-cx-sort-open]") });
      } else {
        var page = new URL(el.href, location.href).searchParams.get("catalog_page") || "1";
        var rel = el.getAttribute("rel");
        update({
          page: page,
          scrollToResults: true,
          focus: function () {
            return (rel && root.querySelector('.fides-cx-pagination a[rel="' + rel + '"]')) || root.querySelector(".fides-cx-pagination a") || root.querySelector(".fides-cx-card__link");
          }
        });
      }
    });

    function openPanel() {
      if (!panel) return;
      snapshot = checkboxes().map(function (box) { return box.checked; });
      panelOpen = true;
      panel.classList.add("is-open");
      panel.setAttribute("role", "dialog");
      panel.setAttribute("aria-modal", "true");
      var openBtn = form.querySelector("[data-cx-open]");
      if (openBtn) openBtn.setAttribute("aria-expanded", "true");
      document.documentElement.classList.add("fides-ds-scroll-locked");
      updateDraft();
      var close = panel.querySelector("[data-cx-close]");
      if (close) close.focus();
    }

    function closePanel(restore) {
      if (!panelOpen) return;
      if (restore && snapshot) {
        checkboxes().forEach(function (box, i) { box.checked = !!snapshot[i]; });
        updateDraft();
      }
      panelOpen = false;
      panel.classList.remove("is-open");
      panel.removeAttribute("role");
      panel.removeAttribute("aria-modal");
      var openBtn = form.querySelector("[data-cx-open]");
      if (openBtn) {
        openBtn.setAttribute("aria-expanded", "false");
        openBtn.focus();
      }
      document.documentElement.classList.remove("fides-ds-scroll-locked");
    }

    var openBtn = form.querySelector("[data-cx-open]");
    if (openBtn) openBtn.addEventListener("click", openPanel);
    if (panel) {
      var closeBtn = panel.querySelector("[data-cx-close]");
      if (closeBtn) closeBtn.addEventListener("click", function () { closePanel(true); });
      var clearDraft = panel.querySelector("[data-cx-clear-draft]");
      if (clearDraft) clearDraft.addEventListener("click", function () {
        checkboxes().forEach(function (box) { box.checked = false; });
        updateDraft();
      });
      panel.addEventListener("keydown", function (event) {
        if (!panelOpen) return;
        if (event.key === "Escape") {
          event.preventDefault();
          closePanel(true);
        } else {
          trapFocus(panel, event);
        }
      });
      WIDE.addEventListener("change", function () {
        if (WIDE.matches) closePanel(true);
      });
    }

    var sheet = root.querySelector("[data-cx-sort-sheet]");
    var sortOpen = form.querySelector("[data-cx-sort-open]");
    function closeSheet() {
      if (!sheet || sheet.hidden) return;
      sheet.hidden = true;
      if (sortOpen) {
        sortOpen.setAttribute("aria-expanded", "false");
        sortOpen.focus();
      }
      document.documentElement.classList.remove("fides-ds-scroll-locked");
    }
    if (sortOpen && sheet) {
      sortOpen.addEventListener("click", function () {
        sheet.hidden = false;
        sortOpen.setAttribute("aria-expanded", "true");
        document.documentElement.classList.add("fides-ds-scroll-locked");
        var current = sheet.querySelector('[aria-current="true"]') || sheet.querySelector("a");
        if (current) current.focus();
      });
      var sortClose = sheet.querySelector("[data-cx-sort-close]");
      if (sortClose) sortClose.addEventListener("click", closeSheet);
      sheet.addEventListener("click", function (event) {
        if (event.target === sheet) closeSheet();
      });
      sheet.addEventListener("keydown", function (event) {
        if (sheet.hidden) return;
        if (event.key === "Escape") {
          event.preventDefault();
          closeSheet();
        } else {
          trapFocus(sheet, event);
        }
      });
    }

    window.addEventListener("popstate", function () {
      if (location.pathname !== basePath) return;
      var st = applyUrl(location.href);
      if (st) renderLocal(st, {});
    });

    root.addEventListener("click", function (event) {
      var link = event.target.closest && event.target.closest(".fides-cx-card__link");
      var card = link && link.closest("[data-org-id]");
      if (card && window.FidesDS && window.FidesDS.rememberReturn) {
        window.FidesDS.rememberReturn("organization", card.getAttribute("data-org-id"), window.location.href, event.detail === 0);
      }
    });
  }

  onReady(function () {
    Array.prototype.forEach.call(document.querySelectorAll(".fides-cx[data-cx-overview]"), initOverview);
  });
})();
