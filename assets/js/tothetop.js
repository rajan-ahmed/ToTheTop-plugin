(function(){
	'use strict';
	// Ensure settings exist
	if ( typeof tttSettings === 'undefined' ) return;
	var settings = tttSettings;

	// Find the button printed by PHP
	var btn = document.getElementById('ttt-button');
	if ( ! btn ) return;

	// Inject inline SVG so currentColor works reliably
	if ( settings.svgInline && settings.svgInline.length ) {
		// sanitize basic: allow <svg ...> content only by stripping script tags - note: server already supplies svg file
		var svg = settings.svgInline.replace(/<\?xml.*?\?>/g, '').trim();
		btn.innerHTML = svg;
	} else {
		// fallback simple svg
		btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="11" stroke="currentColor" stroke-width="2" fill="none"/><path d="M12 8l-5 5h3v5h4v-5h3l-5-5z" fill="currentColor"/></svg>';
	}

	// Apply color (currentColor will use this)
	btn.style.color = settings.color || '#111111';

	// Positioning offsets
	btn.style.position = 'fixed';
	btn.style.bottom = (settings.offsetY || 20) + 'px';
	if ( settings.position === 'left' ) {
		btn.style.left = (settings.offsetX || 20) + 'px';
	} else {
		btn.style.right = (settings.offsetX || 20) + 'px';
	}

	// Detect which size to use (priority: viewport width)
	function detectSize() {
		var w = window.innerWidth || document.documentElement.clientWidth;
		if ( w <= 480 ) { // small mobile
			return settings.sizeMobile || settings.legacySize || 28;
		}
		if ( w <= 1024 ) { // tablet up to 1024
			return settings.sizeTablet || settings.legacySize || 36;
		}
		return settings.sizeDesktop || settings.legacySize || 44;
	}

	function applySize() {
		var size = detectSize();
		btn.style.width = size + 'px';
		btn.style.height = size + 'px';
		var svgEl = btn.querySelector('svg');
		if ( svgEl ) {
			svgEl.setAttribute('width', size);
			svgEl.setAttribute('height', size);
		}
	}

	// Toggle visibility on scroll
	function toggle() {
		var show = (window.scrollY || window.pageYOffset) > (settings.threshold || 300);
		btn.classList.toggle('ttt-visible', show);
	}

	// Accessibility: keyboard shortcut (Ctrl/Cmd+T)
	document.addEventListener('keydown', function(e){
		if ( (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 't' ) {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		}
	});

	// Event listeners
	applySize();
	window.addEventListener('resize', applySize);
	window.addEventListener('scroll', toggle, { passive: true });
	window.addEventListener('load', toggle);

	// Click behaviour
	btn.addEventListener('click', function(){
		window.scrollTo({ top: 0, behavior: 'smooth' });
	});
})();