/**
 * Komponen Alpine untuk form prediksi: dropdown berjenjang dari katalog Random Forest
 * dan pengelolaan foto (pratinjau, hapus, pilih sisi) tanpa fetch, form tetap dikirim biasa (multipart).
 */
export default (config = {}) => ({
    // ---- katalog
    catalogUrl: config.catalogUrl ?? '/api/catalog',
    catalog: [],
    loading: true,
    catalogError: null,
    brand: config.brand ?? '',
    model: config.model ?? '',
    storage: config.storage ?? '',

    // ---- foto
    photos: [],
    photoError: null,
    dragging: false,
    submitting: false,
    maxPhotos: 6,
    maxBytes: 5 * 1024 * 1024,
    allowedTypes: ['image/jpeg', 'image/png', 'image/webp'],

    async init() {
        try {
            const res = await fetch(this.catalogUrl, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message ?? 'Katalog model gagal dimuat.');
            }
            this.catalog = data.brands ?? [];
        } catch (e) {
            this.catalogError = e.message || 'Katalog model gagal dimuat.';
        } finally {
            this.loading = false;
        }
    },

    // ---- dropdown berjenjang
    get brands() {
        return this.catalog.map((b) => b.brand);
    },
    get models() {
        const b = this.catalog.find((x) => x.brand === this.brand);
        return b ? b.models : [];
    },
    get currentModel() {
        return this.models.find((m) => m.model === this.model) ?? null;
    },
    get storages() {
        return this.currentModel ? this.currentModel.storages : [];
    },
    get ram() {
        const specs = this.currentModel?.specs ?? [];
        const spec = specs.find((s) => String(s.storage) === String(this.storage));
        return spec?.ram ?? '';
    },
    onBrandChange() {
        this.model = '';
        this.storage = '';
    },
    onModelChange() {
        this.storage = '';
    },

    // ---- foto
    onPick(event) {
        this.addFiles(Array.from(event.target.files));
    },
    onDrop(event) {
        this.dragging = false;
        this.addFiles(Array.from(event.dataTransfer.files));
    },
    addFiles(files) {
        this.photoError = null;
        for (const file of files) {
            if (this.photos.length >= this.maxPhotos) {
                this.photoError = `Maksimal ${this.maxPhotos} foto.`;
                break;
            }
            if (!this.allowedTypes.includes(file.type)) {
                this.photoError = `${file.name}: format harus JPG, PNG, atau WebP.`;
                continue;
            }
            if (file.size > this.maxBytes) {
                this.photoError = `${file.name}: ukuran melebihi 5 MB.`;
                continue;
            }
            const side = this.photos.length === 0 ? 'front' : 'other';
            this.photos.push({ file, url: URL.createObjectURL(file), side });
        }
        this.syncInput();
    },
    remove(index) {
        URL.revokeObjectURL(this.photos[index].url);
        this.photos.splice(index, 1);
        this.photoError = null;
        this.syncInput();
    },
    /** Menyalin foto terpilih ke <input type="file"> agar ikut terkirim saat form disubmit. */
    syncInput() {
        const dt = new DataTransfer();
        this.photos.forEach((p) => dt.items.add(p.file));
        this.$refs.fileInput.files = dt.files;
    },
    get hasFront() {
        return this.photos.some((p) => p.side === 'front');
    },
    get canSubmit() {
        return !this.submitting && !!this.brand && !!this.model && !!this.storage
            && this.photos.length >= 1 && this.hasFront;
    },
    formatSize(bytes) {
        return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    },
});