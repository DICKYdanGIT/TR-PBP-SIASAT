import { useEffect, useRef } from 'react';

export default function RecordDialog({ open, onClose, wide = false, children }) {
    const ref = useRef(null);

    useEffect(() => {
        const dialog = ref.current;
        if (!dialog) return;
        if (open && !dialog.open) dialog.showModal();
        if (!open && dialog.open) dialog.close();
    }, [open]);

    return (
        <dialog ref={ref} className={`record-dialog${wide ? ' dialog-wide' : ''}`} onClose={onClose}>
            {open ? children : null}
        </dialog>
    );
}
