import { all, ready, setField, bindMatching } from "../../../dom.js";
import leaderLineUrl from "leader-line/leader-line.min.js?url";

const connections = [
  {
    start: 6,
    end: 7,
    options: {
      startSocket: "top",
      endSocket: "top",
      gradient: true,
      size: 8,
      dash: { animation: true },
    },
    delay: 200,
  },
  {
    start: 7,
    end: 6,
    options: {
      startSocket: "bottom",
      endSocket: "bottom",
      gradient: true,
      reverseGradient: true,
      size: 8,
      dash: { animation: true },
    },
    delay: 200,
  },
  { start: 6, end: 4, options: { path: "magnet", endSocket: "right", color: "left" }, delay: 600 },
  { start: 6, end: 9, options: { path: "magnet", endSocket: "right", color: "left" }, delay: 600 },
  { start: 7, end: 5, options: { path: "magnet", color: "right" }, delay: 600 },
  { start: 7, end: 10, options: { path: "magnet", color: "right", dash: true }, delay: 600 },
  { start: 4, end: 3, options: { color: "left" }, delay: 1200 },
  { start: 9, end: 11, options: { color: "left" }, delay: 1200 },
  {
    start: 8,
    end: 5,
    options: { path: "magnet", endSocket: "right", color: "right" },
    delay: 1200,
  },
  {
    start: 8,
    end: 10,
    options: { path: "magnet", endSocket: "right", color: "right", dash: true },
    delay: 1200,
  },
  { start: 10, end: 12, options: { startSocket: "bottom", color: "right" }, delay: 1200 },
  { start: 4, end: 2, options: { endSocket: "right", color: "left" }, delay: 1500 },
  { start: 9, end: 13, options: { endSocket: "right", color: "left" }, delay: 1500 },
  {
    start: 10,
    end: 14,
    options: { startSocket: "bottom", endSocket: "left", color: "right" },
    delay: 1500,
  },
  { start: 4, end: 1, options: { endSocket: "right", color: "left" }, delay: 1800 },
];

let lines = [];
let resizeTimer;

function clearLines() {
  lines.forEach((line) => line.remove());
  lines = [];
}

function drawLines() {
  clearLines();

  if (window.innerWidth <= 800) return;

  const LeaderLine = window.LeaderLine;
  const styles = getComputedStyle(document.documentElement);
  const colors = {
    left: styles.getPropertyValue("--color-tertiary-100").trim(),
    right: styles.getPropertyValue("--color-secondary-200").trim(),
  };

  connections.forEach(({ start, end, options, delay }) => {
    const resolvedOptions = {
      hide: true,
      size: 4,
      ...options,
    };

    if (resolvedOptions.color) {
      resolvedOptions.color = colors[resolvedOptions.color];
    }

    if (resolvedOptions.gradient) {
      resolvedOptions.startPlugColor = resolvedOptions.reverseGradient ? colors.right : colors.left;
      resolvedOptions.endPlugColor = resolvedOptions.reverseGradient ? colors.left : colors.right;
      delete resolvedOptions.reverseGradient;
    }

    const line = new LeaderLine(
      document.getElementById(`box${start}`),
      document.getElementById(`box${end}`),
      resolvedOptions,
    );

    lines.push(line);
    window.setTimeout(() => line.show("draw", { duration: 600 }), delay);
  });
}

const script = document.createElement("script");
script.src = leaderLineUrl;
script.addEventListener("load", async () => {
  await document.fonts.ready;
  drawLines();

  window.addEventListener("resize", () => {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(drawLines, 150);
  });
});
document.head.append(script);

ready(() => {
  document.querySelector("[data-show-graph-example]")?.addEventListener("click", (event) => {
    document.querySelector(".concept-graph-exercise").dataset.example = "true";
    all("[data-example-text]").forEach((concept) => {
      concept.textContent = concept.dataset.exampleText;
      concept.dataset.correct = "true";
    });
    document.querySelector("[data-graph-description]").hidden = true;
    document.querySelector("[data-graph-example-description]").hidden = false;
    event.currentTarget.hidden = true;
    lines.forEach((line) => line.position());
  });

  all(".concept-graph__box:has(.js-field)").forEach((box) => box.classList.add("droppable"));
  bindMatching({
    sources: ".concept-graph__choice",
    targets: ".concept-graph__box:has(.js-field)",
    updated: () => {
      all(".concept-graph__box.droppable .js-field").forEach((field) => {
        if (field.value === "0") setField(field, "");
      });
      lines.forEach((line) => line.position());
    },
  });
});
