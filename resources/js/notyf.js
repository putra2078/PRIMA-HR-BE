import { Notyf } from "notyf";
import 'notyf/notyf.min.css';

const notyf = new Notyf();

window.addEventListener('notyf', e => {
    notyf.open({
        type: e.detail.status,
        message: e.detail.message,
    });
});

export default notyf;