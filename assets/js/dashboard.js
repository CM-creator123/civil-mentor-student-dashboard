document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.cm-sd-sidebar nav a').forEach(function (link) {
		link.addEventListener('click', function () {
			document.querySelectorAll('.cm-sd-sidebar nav a').forEach(function (item) {
				item.classList.remove('is-active');
			});
			link.classList.add('is-active');
		});
	});
});
