window.onload = () => {
	const galleryBreakpoint = 992;
	const port = window.matchMedia("(orientation: portrait)");
	const galleryContainer = document.querySelector(
		".wp-block-restauranted-rd-image-gallery",
	);

	if (galleryContainer) {
		const imagePreviewFrame = galleryContainer.querySelector(
			".image-preview-frame",
		);

		let galleryWidth = galleryContainer.offsetWidth;

		const scrollableContent = document.querySelector(".gallery-thumbnails");

		const galleries =
			document.querySelectorAll(".wp-block-restauranted-rd-image-gallery") ||
			[];

		function setHeight(target, cw) {
			const tw = parseInt(target.getAttribute("data-w"));
			const th = parseInt(target.getAttribute("data-h"));
			const tdif = Math.round((th / tw) * 100) / 100;
			let tsetHeight = cw * tdif;
			if (cw <= galleryBreakpoint) {
				tsetHeight += 65;
			}
			return tsetHeight;
		}

		galleries.forEach((gallery) => {
			const imagePrev = gallery.querySelector(".image-preview");

			const thumbs = gallery.querySelectorAll(".thumb");

			if (thumbs?.[0]) {
				thumbs[0].classList.add("selected");
				imagePrev.src = thumbs[0].dataset.largeSize;
				galleryWidth = galleryContainer.offsetWidth;
				galleryContainer.style.height = `${setHeight(
					thumbs[0],
					galleryWidth,
				)}px`;
			}

			thumbs.forEach((thumb) => {
				thumb.addEventListener("click", () => {
					thumbs.forEach((t) => {
						t.classList.remove("selected");
					});
					thumb.classList.add("selected");
					imagePrev.src = thumb.dataset.largeSize;
					galleryWidth = galleryContainer.offsetWidth;
					galleryContainer.style.height = `${setHeight(thumb, galleryWidth)}px`;
				});
			});

			const currentImage = scrollableContent.querySelector(".selected");
			if (currentImage) {
				port.addEventListener("change", (e) => {
					galleryWidth = galleryContainer.offsetWidth;
					galleryContainer.style.height = `${setHeight(
						currentImage,
						galleryWidth,
					)}px`;
				});
			}
		});

		const leftArrow = document.querySelector(".left-arrow");
		const rightArrow = document.querySelector(".right-arrow");

		leftArrow.addEventListener("click", () => {
			scrollableContent.scrollBy({
				left: -300,
				behavior: "smooth",
			});
		});

		rightArrow.addEventListener("click", () => {
			scrollableContent.scrollBy({
				left: 300,
				behavior: "smooth",
			});
		});
	}
};
