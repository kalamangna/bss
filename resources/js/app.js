import './bootstrap';
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';

window.L = L;

const sidebarHeader = document.querySelector('aside > div:first-child');
const sidebarLogo = sidebarHeader?.querySelector('img[alt="Logo BSS Bongki"]');

const appBasePath = window.location.pathname === '/bss' || window.location.pathname.startsWith('/bss/') ? '/bss' : '';

if (sidebarLogo) {
	sidebarLogo.loading = 'eager';
} else if (sidebarHeader) {
	const logoFrame = document.createElement('div');
	logoFrame.className = 'flex h-10 w-10 items-center justify-center rounded-xl border border-[#d6f1e6] bg-[#effbf6]';
	const logoImage = document.createElement('img');
	logoImage.src = `${appBasePath}/images/logo-bss-bongki.png?v=2`;
	logoImage.alt = 'Logo BSS Bongki';
	logoImage.className = 'h-8 w-8 rounded-lg object-contain';
	logoFrame.appendChild(logoImage);
	sidebarHeader.prepend(logoFrame);
}

const navbarPageTitle = document.querySelector('header.sticky h1');

if (navbarPageTitle) {
	const navbarLocationTitle = 'Kec. Sinjai Utara Kab. Sinjai';
	const applyNavbarLocationTitle = () => {
		if (navbarPageTitle.textContent !== navbarLocationTitle) {
			navbarPageTitle.textContent = navbarLocationTitle;
		}
	};

	applyNavbarLocationTitle();
	new MutationObserver(applyNavbarLocationTitle).observe(navbarPageTitle, {
		childList: true,
		characterData: true,
		subtree: true,
	});
	navbarPageTitle.classList.remove('text-lg', 'text-sm', 'font-bold', 'font-semibold');
	navbarPageTitle.classList.add('navbar-location-title', 'text-xs', 'font-semibold', 'tracking-tight', 'whitespace-nowrap');
}

const currentHour = new Date().getHours();
const greeting = currentHour >= 5 && currentHour < 12
	? 'Selamat pagi'
	: currentHour < 16
		? 'Selamat siang'
		: currentHour < 19
			? 'Selamat sore'
			: 'Selamat malam';
const profileName = document.querySelector('header .hidden.text-left p.text-sm.font-bold');

if (profileName) {
	profileName.textContent = greeting;
}

document.querySelectorAll('main .border-red-200, main .border-l-4').forEach((alert) => {
	if (alert.closest('.login-logo-frame')) {
		return;
	}

	window.setTimeout(() => {
		alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
		alert.style.opacity = '0';
		alert.style.transform = 'translateY(-4px)';
		window.setTimeout(() => alert.remove(), 300);
	}, 3500);
});

const fieldExamples = {
	no_kk: 'Contoh: 7307010101010001',
	kode_wilayah: 'Contoh: BKG-001',
	lingkungan: 'Contoh: Bongki Timur',
	rw: 'Contoh: 001',
	rt: 'Contoh: 001',
	nik: 'Contoh: 7307010101010001',
	nama_kepala_keluarga: 'Contoh: Ahmad Fauzi',
	nama_lengkap: 'Contoh: Siti Aminah',
	hubungan_keluarga: 'Contoh: Kepala Keluarga',
	alamat_lengkap: 'Contoh: Jl. Persatuan No. 10',
	tanggal_lahir: 'Contoh: 1990-01-15',
	penghasilan_keluarga: 'Contoh: 2500000',
	penghasilan_kepala: 'Contoh: 2500000',
	nama_file: 'Contoh: kk-7307010101010001.pdf',
};

document.querySelectorAll('input[name], textarea[name], select[name]').forEach((field) => {
	const name = field.name.replace(/\[\]$/, '');
	const example = fieldExamples[name];

	if (!example || field.type === 'checkbox' || field.type === 'radio') {
		return;
	}

	if (field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement) {
		field.setAttribute('placeholder', field.getAttribute('placeholder') || example);
	}
});

// Dialog konfirmasi menggantikan confirm() bawaan browser; form memakai atribut data-confirm.
const confirmDialog = document.getElementById('confirm-dialog');
const confirmedForms = new WeakSet();

const confirmActionLabel = (message) => {
	const labels = [['Hapus', 'Hapus Data'], ['Nonaktifkan', 'Nonaktifkan Data'], ['Aktifkan', 'Aktifkan Data'], ['Impor', 'Impor Data']];
	return labels.find(([prefix]) => message.startsWith(prefix))?.[1] ?? 'Konfirmasi Tindakan';
};

document.addEventListener('submit', (event) => {
	const form = event.target;

	if (!(form instanceof HTMLFormElement) || event.defaultPrevented || form.method === 'get' || form.method === 'dialog') {
		return;
	}

	if (form.dataset.confirm && confirmDialog && !confirmedForms.has(form)) {
		event.preventDefault();
		const submitter = event.submitter;
		confirmDialog.querySelector('#confirm-dialog-message').textContent = form.dataset.confirm;
		confirmDialog.querySelector('#confirm-dialog-action').textContent = confirmActionLabel(form.dataset.confirm);
		confirmDialog.returnValue = '';
		confirmDialog.addEventListener('close', () => {
			if (confirmDialog.returnValue === 'confirm') {
				confirmedForms.add(form);
				form.requestSubmit(submitter);
			}
		}, { once: true });
		confirmDialog.showModal();
		return;
	}

	// Penguncian ditunda agar nilai tombol submit tetap terkirim bersama form.
	setTimeout(() => {
		form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
			button.disabled = true;
			button.setAttribute('aria-busy', 'true');
			if (button.children.length === 0 && button.dataset.originalText === undefined) {
				button.dataset.originalText = button.textContent;
				button.textContent = 'Memproses...';
			}
		});
	}, 0);
});

// Halaman dari cache tombol Kembali harus bisa dikirim ulang.
window.addEventListener('pageshow', (event) => {
	if (!event.persisted) return;
	document.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
		button.disabled = false;
		button.removeAttribute('aria-busy');
		if (button.dataset.originalText !== undefined) {
			button.textContent = button.dataset.originalText;
			delete button.dataset.originalText;
		}
	});
});
