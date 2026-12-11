import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

Alpine.plugin(focus);

/**
 * Drag-and-drop attachment picker.
 * Keeps the real <input type="file"> in sync so the browser submits the files.
 */
Alpine.data('uploader', () => ({
    files: [],
    errors: [],
    drag: false,
    maxFiles: 5,
    maxBytes: 5 * 1024 * 1024,
    allowed: ['image/jpeg', 'image/png', 'application/pdf'],

    add(list) {
        this.errors = [];

        Array.from(list).forEach((file) => {
            if (!this.allowed.includes(file.type)) {
                this.errors.push(`"${file.name}" is not a JPG, PNG or PDF file.`);
                return;
            }
            if (file.size > this.maxBytes) {
                this.errors.push(`"${file.name}" is larger than 5 MB.`);
                return;
            }
            if (this.files.some((f) => f.name === file.name && f.size === file.size)) {
                return;
            }
            if (this.files.length >= this.maxFiles) {
                this.errors.push(`You can attach up to ${this.maxFiles} files.`);
                return;
            }
            file.preview = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
            this.files.push(file);
        });

        this.sync();
    },

    remove(index) {
        const [removed] = this.files.splice(index, 1);
        if (removed?.preview) URL.revokeObjectURL(removed.preview);
        this.errors = [];
        this.sync();
    },

    sync() {
        const transfer = new DataTransfer();
        this.files.forEach((f) => transfer.items.add(f));
        this.$refs.input.files = transfer.files;
    },

    size(bytes) {
        return bytes < 1024 * 1024
            ? `${Math.max(1, Math.round(bytes / 1024))} KB`
            : `${(bytes / 1024 / 1024).toFixed(1)} MB`;
    },
}));

window.Alpine = Alpine;
Alpine.start();
