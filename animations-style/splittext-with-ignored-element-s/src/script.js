gsap.registerPlugin(SplitText);

document.fonts.ready.then(() => {
  gsap.set("h2", { opacity: 1 });

  const headlineSplit = SplitText.create("h2", {
    type: "words",
    wordsClass: "word++",
    ignore: "sup"
  });

  gsap.from(headlineSplit.words, {
    y: -100,
    opacity: 0,
    rotation: "random(-80, 80)",
    stagger: 0.1,
    duration: 1,
    ease: "back"
  });
});
