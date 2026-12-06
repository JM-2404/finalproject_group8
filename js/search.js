/**
 * SEARCH, SORT AND DISPLAY (Josh)
 * Uses the "venues" array that explore.php writes into the page
 * and the functions in filters.js.
 *
 * How it works (viva summary):
 *   - explore.php puts the venues from the database into a JS array called `venues`.
 *   - Every time the user types, ticks a filter or changes a dropdown,
 *     updateResults() runs: search -> match needs -> filter -> sort -> renderVenues().
 *   - Nothing is sent back to the server; it all happens instantly in the browser.
 */

// References to the HTML elements on explore.php that we read from / write into.

const venueList = document.getElementById("venue-list");
const searchInput = document.getElementById("search-input");
const resultCount = document.getElementById("result-count");

// Labels for each outcome. A symbol and words are used, never colour alone.
const OUTCOME_LABELS = {
  "met": "\u2713 Meets your needs",
  "unverified": "? Not yet verified",
  "not-met": "\u2717 Does not meet your needs"
};

// Escape text before putting it in HTML, so venue names can't inject code (XSS).
function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text == null ? "" : String(text);
  return div.innerHTML;
}

// Link to a venue page, carrying the ticked filters as ?needs=...
function venueLink(id) {
  const selected = getSelectedFeatures();
  let href = "venue-details.php?id=" + id;
  if (selected.length > 0) {
    href += "&needs=" + encodeURIComponent(selected.join(","));
  }
  return href;
}

// Remember the ticked filters for this visit, so "Back to Explore" keeps them.
const NEEDS_STORAGE_KEY = "accessable.needs";

function rememberNeeds() {
  try {
    sessionStorage.setItem(NEEDS_STORAGE_KEY, JSON.stringify(getSelectedFeatures()));
  } catch (e) {
    // Storage can be blocked (private mode); the filters still work.
  }
}

// Tick the boxes from this visit, or else from the needs saved to the account.
function restoreNeeds() {
  let keys = null;
  try {
    keys = JSON.parse(sessionStorage.getItem(NEEDS_STORAGE_KEY));
  } catch (e) {
    keys = null;
  }
  if (!Array.isArray(keys)) {
    keys = (typeof savedNeeds !== "undefined" && Array.isArray(savedNeeds)) ? savedNeeds : [];
  }
  document.querySelectorAll(".filters input[type='checkbox']").forEach(function (box) {
    box.checked = keys.indexOf(box.value) !== -1;
  });
}

// Pick the line drawing that fits the type of place: first from words in the
// name, then from its category, and finally the drawing of its group.
const ART_BY_NAME = [
  [/librar/i, "library"],
  [/amphithe|auditorium/i, "amphitheatre"],
  [/hous|hostel|residen|dorm/i, "housing"],
  [/cafeteria|canteen|dining|food|caf\u00e9|cafe/i, "dining"],
  [/gym|sport|field|court|pool|stadium/i, "sports"],
  [/innovation|hive|entrepreneur|incubat/i, "innovation"],
  [/engineer|stem|science|lab/i, "lab"],
  [/lecture|classroom|teaching/i, "lecture"]
];
const ART_BY_CATEGORY = { academic: "lecture", dining: "dining", sports: "sports", residence: "housing" };

function artFor(v) {
  if (typeof categoryArtSvg === "undefined") {
    return "";
  }
  if (v.group === "universities") {
    for (let i = 0; i < ART_BY_NAME.length; i++) {
      if (ART_BY_NAME[i][0].test(v.name)) {
        return categoryArtSvg[ART_BY_NAME[i][1]] || "";
      }
    }
    const byCategory = ART_BY_CATEGORY[(v.category || "").toLowerCase()];
    if (byCategory && categoryArtSvg[byCategory]) {
      return categoryArtSvg[byCategory];
    }
  }
  return categoryArtSvg[v.group] || "";
}

// Small score ring, like the one on the venue page. The number is written
// inside it and read out in words, so the colour is never the only clue.
function scoreRing(score) {
  const s = Math.max(0, Math.min(100, Number(score) || 0));
  const band = s >= 70 ? "high" : (s >= 50 ? "mid" : "low");
  const length = 2 * Math.PI * 52;
  const offset = length * (1 - s / 100);
  return '<div class="card-score score-' + band + '">' +
         '<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">' +
         '<circle class="ring-track" cx="60" cy="60" r="52"></circle>' +
         '<circle class="ring-value" cx="60" cy="60" r="52" stroke-dasharray="' + length.toFixed(1) +
         '" stroke-dashoffset="' + offset.toFixed(1) + '"></circle>' +
         '<text x="60" y="72" class="ring-number">' + s + "</text></svg>" +
         '<span class="sr-only">Accessibility score ' + s + " out of 100</span></div>";
}

// Key features as a row of icons. Each one has a symbol for its status
// (tick, cross or question mark) and a written label for screen readers.
const CARD_FEATURES = [
  ["wheelchairEntrance", "\u267F\uFE0E"],
  ["ramps", "↗"],
  ["elevator", "⇅"],
  ["accessibleToilet", "WC"],
  ["parking", "P"],
  ["wideDoors", "↔"]
];
const STATUS_WORDS = {
  available: ["✓", "available"],
  unavailable: ["✗", "not available"],
  unknown: ["?", "not yet verified"]
};

function featureRow(features) {
  let available = 0;
  let html = '<ul class="card-features" aria-label="Key accessibility features">';
  CARD_FEATURES.forEach(function (f) {
    const status = (features && features[f[0]]) || "unknown";
    const word = STATUS_WORDS[status] || STATUS_WORDS.unknown;
    const label = FEATURE_LABELS[f[0]] + ": " + word[1];
    if (status === "available") {
      available++;
    }
    html += '<li class="feat feat-' + status + '" title="' + escapeHtml(label) + '">' +
            '<span class="feat-icon" aria-hidden="true">' + f[1] + "</span>" +
            '<span class="feat-mark" aria-hidden="true">' + word[0] + "</span>" +
            '<span class="sr-only">' + escapeHtml(label) + "</span></li>";
  });
  html += "</ul>";
  html += '<p class="card-features-summary">' + available + " of " + CARD_FEATURES.length +
          " key features confirmed</p>";
  return html;
}

// Draw the venue cards.
function renderVenues(items) {
  venueList.innerHTML = "";

  if (items.length === 0) {
    venueList.innerHTML = "<p>No venues match your search.</p>";
  }

  items.forEach(function (item) {
    const v = item.venue;
    const m = item.match;

    const card = document.createElement("article");
    card.className = "venue-card";

    let html = "";

    // Top of the card: the photo, or the category's line drawing when there is none.
    // alt is empty because the venue name right below already describes it.
    html += '<div class="venue-card-media">';
    if (v.image) {
      html += '<img class="venue-card-img" src="' + escapeHtml(v.image) + '" alt="" loading="lazy">';
    } else {
      html += '<div class="venue-card-art">' + artFor(v) + "</div>";
    }
    html += scoreRing(v.score);
    html += "</div>";

    html += '<div class="venue-card-body">';

    // The name is a link; CSS stretches it so the whole card is clickable.
    // The ticked filters travel with it, so the venue page can check them too.
    html += '<h3><a href="' + venueLink(v.id) + '">' + escapeHtml(v.name) + "</a></h3>";
    if (v.parentVenue) {
      html += "<p>" + escapeHtml(v.parentVenue) + "</p>";
    }
    html += "<p>" + escapeHtml(v.location) + " | " + escapeHtml(v.category) + "</p>";

    // Outcome badge and counts, only when the user ticked something.
    if (m.outcome !== "none") {
      html += '<p class="match-badge match-' + m.outcome + '">' +
              OUTCOME_LABELS[m.outcome] + "</p>";
      html += '<p class="match-counts">' + m.met + " met, " +
              m.missing.length + " missing, " + m.unknown.length + " not verified</p>";

      // Offer a request when something is not confirmed available.
      if (m.outcome === "not-met" || m.outcome === "unverified") {
        const ask = m.missing.concat(m.unknown);
        html += '<p><a class="request-link" href="send-request.php?venue_id=' + v.id +
                '&amp;features=' + encodeURIComponent(ask.join(",")) +
                '">Send a request to this venue</a></p>';
      }
    }

    html += featureRow(v.features);

    // Star rating in words as well as stars.
    if (v.rating === null) {
      html += '<p class="card-rating">No reviews yet</p>';
    } else {
      const reviews = Number(v.reviewCount) || 0;
      html += '<p class="card-rating"><span aria-hidden="true">★</span> ' +
              escapeHtml(Number(v.rating).toFixed(1)) + " / 5 · " +
              reviews + (reviews === 1 ? " review" : " reviews") + "</p>";
    }

    html += "</div>";

    // Put the built HTML inside the card and add the card to the page.
    card.innerHTML = html;
    venueList.appendChild(card);
  });

  resultCount.textContent = items.length + " venues found";
}

// Keep venues whose name, parent, location or category contains the search text.
function searchVenues(text) {
  const q = text.toLowerCase().trim();
  // filter() keeps only the venues for which this function returns true.
  return venues.filter(function (v) {
    return v.name.toLowerCase().includes(q) ||
           (v.parentVenue || "").toLowerCase().includes(q) ||
           (v.location || "").toLowerCase().includes(q) ||
           (v.category || "").toLowerCase().includes(q);
  });
}

// Sort by the dropdown choice. slice() copies the list so the original stays unchanged.
function sortItems(items) {
  const choice = document.getElementById("sort-select").value;
  const sorted = items.slice();

  if (choice === "score") {
    sorted.sort(function (a, b) { return b.venue.score - a.venue.score; });
  } else if (choice === "rating") {
    sorted.sort(function (a, b) { return (b.venue.rating || 0) - (a.venue.rating || 0); });
  } else if (choice === "name") {
    sorted.sort(function (a, b) { return a.venue.name.localeCompare(b.venue.name); });
  }
  return sorted;
}

// Best matches first. Array.sort is stable, so the sort above is kept within each group.
const OUTCOME_RANK = { "met": 0, "unverified": 1, "not-met": 2, "none": 0 };

function updateResults() {
  const selected = getSelectedFeatures();
  rememberNeeds();
  const show = document.getElementById("outcome-filter").value;

  // 1. search, 2. match against the ticked features
  let items = searchVenues(searchInput.value).map(function (v) {
    return { venue: v, match: matchVenue(v, selected) };
  });

  // 3. "Show" dropdown (only has an effect when features are ticked)
  if (selected.length > 0 && show !== "all") {
    items = items.filter(function (item) { return item.match.outcome === show; });
  }

  // 4. sort, then bring the best matches to the top
  items = sortItems(items);
  if (selected.length > 0) {
    items.sort(function (a, b) {
      return OUTCOME_RANK[a.match.outcome] - OUTCOME_RANK[b.match.outcome];
    });
  }

  renderVenues(items);
}

// Re-run whenever the user changes something.
searchInput.addEventListener("input", updateResults);
document.getElementById("sort-select").addEventListener("change", updateResults);
document.getElementById("outcome-filter").addEventListener("change", updateResults);
document.querySelectorAll(".filters input[type='checkbox']").forEach(function (box) {
  box.addEventListener("change", updateResults);
});

document.getElementById("clear-filters").addEventListener("click", function () {
  document.querySelectorAll(".filters input[type='checkbox']").forEach(function (box) {
    box.checked = false;
  });
  document.getElementById("outcome-filter").value = "all";
  updateResults();
});

// Show everything when the page loads (with any remembered or saved needs ticked).
restoreNeeds();
updateResults();