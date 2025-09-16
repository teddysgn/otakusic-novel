"use strict";
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".cards-wrapper-12").forEach(function (wrapper) {
    const container = wrapper.querySelector(".cards-item-wrapper-12");
    const track = wrapper.querySelector("#card-12"); // ✅ đúng ID
const cards = Array.from(track.querySelectorAll(".card-wrapper")); // ✅ đúng class
const prevBtn = wrapper.querySelector(".prev-btn-card-12"); // ✅ đúng class
const nextBtn = wrapper.querySelector(".next-btn-card-12"); // ✅ đúng class

    const cardWidth = cards[0].offsetWidth;
    const totalScroll = track.scrollWidth - 24 * (cards.length - 1);

    let currentIndex = 0;
    let isDragging = false;
    let dragStarted = false;
    let startX = 0;
    let scrollStart = 0;

    function goToIndex(index) {
      index = Math.max(0, Math.min(index, cards.length - 1));
      cards.forEach((card, i) => {
        card.classList.toggle("active", i === index);
        card.classList.toggle("final-card", i === cards.length - 1 && i === index);
      });
      container.scrollLeft = cards[index].offsetLeft;
      currentIndex = index;
      updateButtons();
    }

    function updateButtons() {
      const scrollLeft = container.scrollLeft;
      const visibleWidth = container.offsetWidth;
      prevBtn.style.opacity = scrollLeft <= 0 ? "0" : "0.8";
      prevBtn.style.visibility = scrollLeft <= 0 ? "hidden" : "visible";
      nextBtn.style.opacity = scrollLeft + visibleWidth >= totalScroll ? "0" : "0.8";
      nextBtn.style.visibility = scrollLeft + visibleWidth >= totalScroll ? "hidden" : "visible";
    }

    function getEventX(e) {
      return e.type.includes("mouse") ? e.pageX : e.touches[0].clientX;
    }

    function onDragStart(e) {
      isDragging = true;
      dragStarted = false;
      startX = getEventX(e);
      scrollStart = container.scrollLeft;
    }

    function onDragMove(e) {
      if (!isDragging) return;
      const diff = getEventX(e) - startX;
      if (Math.abs(diff) > 5) dragStarted = true;
      container.scrollLeft = scrollStart - diff;
    }

    function onDragEnd() {
      if (!isDragging) return;
      isDragging = false;
      const index = Math.round(container.scrollLeft / cardWidth);
      goToIndex(index);
    }

    track.addEventListener("click", function (e) {
      if (dragStarted) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });

    prevBtn.addEventListener("click", () => {
      if (currentIndex > 0) goToIndex(currentIndex - 1);
    });

    nextBtn.addEventListener("click", () => {
      if (currentIndex < cards.length - 1) goToIndex(currentIndex + 1);
    });

    ["mousedown", "touchstart"].forEach(ev => track.addEventListener(ev, onDragStart));
    ["mousemove", "touchmove"].forEach(ev => track.addEventListener(ev, onDragMove));
    ["mouseup", "mouseleave", "touchend"].forEach(ev => track.addEventListener(ev, onDragEnd));

    goToIndex(currentIndex);
  });
});