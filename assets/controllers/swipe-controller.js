import { Controller } from "@hotwired/stimulus";

// Past this distance, in pixels, the card leaves
const THRESHOLD = 80;

/* stimulusFetch: 'lazy' */
export default class extends Controller {
  static targets = ["pass", "like"];

  start(event) {
    if (!event.isPrimary || event.button !== 0 || event.target.closest("button")) return;

    this.startX = event.clientX;
    this.element.setPointerCapture(event.pointerId);
    this.element.dataset.dragging = "";
  }

  move(event) {
    if (!this.element.hasPointerCapture(event.pointerId)) return;

    this.element.style.setProperty("--swipe", event.clientX - this.startX);
  }

  end(event) {
    if (!this.element.hasPointerCapture(event.pointerId)) return;

    const distance = event.clientX - this.startX;
    if (event.type === "pointerup" && Math.abs(distance) > THRESHOLD) {
      (distance > 0 ? this.likeTarget : this.passTarget).click();
    }

    delete this.element.dataset.dragging;
    this.element.style.removeProperty("--swipe");
  }

  // Runs on click, just before the Live action
  leave({ currentTarget: button }) {
    const answer = button === this.likeTarget ? "like" : "pass";
    this.element.dataset.swiped = answer;

    // The next card, or the message at the end of the deck
    const next = this.element.nextElementSibling;
    next.inert = false;
    if (button === document.activeElement) {
      next.querySelector(`[data-swipe-target="${answer}"]`)?.focus();
    }
  }
}
