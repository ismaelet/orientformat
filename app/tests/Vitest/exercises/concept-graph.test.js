// @vitest-environment jsdom
import { expect, test, vi } from "vitest";

test("concepts fill empty graph boxes, cannot replace occupied boxes, and can be reset", async () => {
  document.body.innerHTML = `
    <button id="concept-1" class="concept-graph__choice" data-id="1"><p>Flora</p></button>
    <button id="concept-2" class="concept-graph__choice" data-id="2"><p>Fauna</p></button>
    <div class="concept-graph__box"><p></p><input class="js-field" value=""><button class="reset"></button></div>
    <div class="concept-graph__box" id="fixed"><p>Mondo organico</p></div>
  `;
  vi.resetModules();
  await import("../../../resources/js/exercises/pages/skills/ricordare-avanzato/esempio.js");
  window.dispatchEvent(new Event("load"));
  const source = document.querySelector("#concept-1");
  const target = document.querySelector(".concept-graph__box");
  const field = target.querySelector("input");
  const changed = vi.fn();
  field.addEventListener("change", changed);
  const activate = (element) =>
    element.dispatchEvent(new KeyboardEvent("keydown", { key: "Enter" }));
  activate(source);
  activate(target);
  expect(field.value).toBe("1");
  expect(source.style.display).toBe("none");
  expect(target.querySelector("p").textContent).toBe("Flora");
  expect(changed).toHaveBeenCalledOnce();
  activate(document.querySelector("#concept-2"));
  activate(target);
  expect(field.value).toBe("1");
  expect(document.querySelector("#fixed").classList.contains("droppable")).toBe(false);
  target.querySelector(".reset").click();
  expect(field.value).toBe("");
  expect(target.classList.contains("droppable")).toBe(true);
  expect(source.style.display).not.toBe("none");
  expect(target.querySelector("p").textContent).toBe("");
});

test("the correct example replaces reviewed answers and description without changing saved fields", async () => {
  document.body.innerHTML = `
    <button type="button" data-show-graph-example>Mostra esempio corretto</button>
    <p data-graph-description>Original description</p>
    <div data-graph-example-description hidden>Example advice</div>
    <div class="concept-graph-exercise"><p data-example-text="Minerali" data-correct="false">Fauna<span>Errato</span></p></div>
    <input name="speed" value="25">
  `;
  vi.resetModules();
  await import("../../../resources/js/exercises/pages/skills/ricordare-avanzato/esempio.js");
  window.dispatchEvent(new Event("load"));
  document.querySelector("[data-show-graph-example]").click();
  expect(document.querySelector(".concept-graph-exercise").dataset.example).toBe("true");
  expect(document.querySelector("[data-example-text]").textContent).toBe("Minerali");
  expect(document.querySelector("[data-example-text]").dataset.correct).toBe("true");
  expect(document.querySelector("[data-graph-description]").hidden).toBe(true);
  expect(document.querySelector("[data-graph-example-description]").hidden).toBe(false);
  expect(document.querySelector("[data-show-graph-example]").hidden).toBe(true);
  expect(document.querySelector("input").value).toBe("25");
});
