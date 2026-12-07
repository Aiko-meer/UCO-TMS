@once
<style>
    /* ============================================================
       Request detail modals — shared, premium "case file" design.
       Used by every request type (content, creative, trademark,
       soft copy, video) so the admin sees one consistent layout.
       ============================================================ */

    body.layout-app .request-modal .modal-dialog {
        max-width: 940px;
        margin: 1.25rem auto;
    }

    body.layout-app .request-modal .modal-content {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(201, 162, 75, .62);
        border-radius: 1rem;
        background: #F6F5EF;
        box-shadow:
            0 0 0 1px rgba(255, 253, 248, .35),
            0 2rem 5rem -1.5rem rgba(15, 30, 19, .45);
    }

    /* ---------- Header ---------- */
    body.layout-app .request-modal .modal-header {
        position: relative;
        align-items: flex-start;
        padding: 1.5rem 1.6rem 1.4rem;
        border-bottom: 0;
        background:
            radial-gradient(120% 160% at 0% 0%, #2E563B 0%, #1B3524 55%, #122418 100%);
        color: #EEF4E9;
    }

    body.layout-app .request-modal .modal-header::after {
        content: '';
        position: absolute;
        right: -40px;
        bottom: -90px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201, 162, 75, .20), rgba(201, 162, 75, 0) 68%);
        pointer-events: none;
    }

    body.layout-app .request-modal .modal-header > * {
        position: relative;
        z-index: 1;
    }

    body.layout-app .request-modal .modal-title {
        margin: 0;
        color: #FFFFFF;
        font-size: 1.2rem;
        font-weight: 700;
        letter-spacing: -.015em;
        line-height: 1.3;
    }

    body.layout-app .request-modal__glyph {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 2.8rem;
        height: 2.8rem;
        margin-right: 1rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: .8rem;
        background: rgba(255, 255, 255, .10);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .12);
        color: #DCEBCF;
    }

    body.layout-app .request-modal__glyph .material-icons {
        font-size: 1.4rem;
    }

    body.layout-app .request-modal__heading {
        min-width: 0;
    }

    body.layout-app .request-modal__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .35rem .85rem;
        margin-top: .45rem;
        color: #A9C0A7;
        font-size: .78rem;
    }

    body.layout-app .request-modal__ref {
        padding: .18rem .55rem;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: .35rem;
        background: rgba(255, 255, 255, .10);
        color: #F2F7ED;
        font-family: SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .05em;
    }

    body.layout-app .request-modal .modal-header > .request-modal__heading {
        flex: 1 1 auto;
        min-width: 0;
    }

    body.layout-app .request-modal .request-modal__heading > .request-modal__heading {
        flex: 1 1 auto;
        min-width: 0;
    }

    body.layout-app .request-modal__meta {
        width: 100%;
    }

    /* Status pill sits at the end of the meta row so it can never
       overlap the requester name or date, on any screen size. */
    body.layout-app .request-modal__meta .badge {
        position: static;
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        margin-left: auto;
        padding: .38rem .7rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .66rem;
        font-weight: 700;
        letter-spacing: .09em;
        line-height: 1.2;
        text-transform: uppercase;
        white-space: nowrap;
    }

    body.layout-app .request-modal__meta .badge::before {
        content: '';
        width: .42rem;
        height: .42rem;
        margin-right: .4rem;
        border-radius: 50%;
        background: currentColor;
    }

    body.layout-app .request-modal__meta .badge-warning { background: rgba(201, 162, 75, .18); border-color: rgba(201, 162, 75, .45); color: #F2D493; }
    body.layout-app .request-modal__meta .badge-info { background: rgba(122, 166, 196, .18); border-color: rgba(122, 166, 196, .45); color: #CBE4F2; }
    body.layout-app .request-modal__meta .badge-success { background: rgba(120, 180, 130, .18); border-color: rgba(120, 180, 130, .45); color: #CDEBCF; }
    body.layout-app .request-modal__meta .badge-danger { background: rgba(196, 90, 75, .20); border-color: rgba(196, 90, 75, .48); color: #F3C6BE; }
    body.layout-app .request-modal__meta .badge-primary { background: rgba(140, 170, 200, .18); border-color: rgba(140, 170, 200, .45); color: #D3E3F3; }
    body.layout-app .request-modal__meta .badge-secondary { background: rgba(255, 255, 255, .12); border-color: rgba(255, 255, 255, .22); color: #E4EDE0; }

    body.layout-app .request-modal .close {
        position: relative;
        z-index: 2;
        margin: -.25rem -.35rem 0 .9rem;
        padding: .3rem;
        color: #FFFFFF;
        font-size: 1.7rem;
        font-weight: 300;
        line-height: 1;
        opacity: .55;
        text-shadow: none;
    }

    body.layout-app .request-modal .close:hover,
    body.layout-app .request-modal .close:focus {
        color: #FFFFFF;
        opacity: .95;
    }

    /* ---------- Body ---------- */
    body.layout-app .request-modal .modal-body {
        padding: 1.35rem 1.6rem 1.6rem;
        background: #F6F5EF;
        scrollbar-width: thin;
        scrollbar-color: #C6D3BF transparent;
    }

    body.layout-app .request-modal .modal-body::-webkit-scrollbar {
        width: 8px;
    }

    body.layout-app .request-modal .modal-body::-webkit-scrollbar-track {
        background: transparent;
    }

    body.layout-app .request-modal .modal-body::-webkit-scrollbar-thumb {
        border: 2px solid #F6F5EF;
        border-radius: 8px;
        background: #C6D3BF;
    }

    body.layout-app .request-modal .modal-body::-webkit-scrollbar-thumb:hover {
        background: #AEBFA6;
    }

    /* The view/edit form wraps header, body and footer inside scrollable
       dialogs, so it must be the flex column that constrains the body. */
    body.layout-app .request-modal .modal-content > form {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
    }

    body.layout-app .request-modal .modal-content > form > .modal-body {
        min-height: 0;
        overflow-y: auto;
    }

    /* ---------- Sections as cards ---------- */
    body.layout-app .request-modal__section {
        padding: 1.15rem 1.35rem;
        margin-bottom: .9rem;
        border: 1px solid #E3E9DB;
        border-radius: .85rem;
        background: #FFFFFF;
        box-shadow: 0 1px 2px rgba(22, 36, 27, .04);
    }

    body.layout-app .request-modal__section:last-child {
        margin-bottom: 0;
    }

    body.layout-app .request-modal__section + .request-modal__section {
        padding-top: 1.15rem;
        border-top: 1px solid #E3E9DB;
    }

    body.layout-app .request-modal__section-title {
        display: flex;
        align-items: center;
        margin: 0 0 .95rem;
        color: #45644C;
        font-family: "Exo 2", "Helvetica Neue", Arial, sans-serif;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    body.layout-app .request-modal__section-title .material-icons {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.7rem;
        height: 1.7rem;
        margin-right: .6rem;
        border-radius: .45rem;
        background: #EDF3E7;
        color: #3B6B4A;
        font-size: 1rem;
    }

    /* ---------- Field grid ---------- */
    body.layout-app .request-modal__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .9rem 2rem;
        margin: 0;
    }

    body.layout-app .request-modal__grid--single {
        grid-template-columns: 1fr;
    }

    body.layout-app .request-modal__field {
        min-width: 0;
    }

    body.layout-app .request-modal__field--full {
        grid-column: 1 / -1;
    }

    body.layout-app .request-modal__label {
        margin-bottom: .25rem;
        color: #8CA08D;
        font-size: .64rem;
        font-weight: 700;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    body.layout-app .request-modal__value {
        margin: 0;
        color: #1C2E21;
        font-size: .85rem;
        line-height: 1.6;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    body.layout-app .request-modal__value--muted,
    body.layout-app .request-modal__value .text-muted {
        color: #93A494;
    }

    /* ---------- Chips ---------- */
    body.layout-app .request-modal__chips {
        display: flex;
        flex-wrap: wrap;
        margin: -.15rem;
    }

    body.layout-app .request-modal__chip {
        display: inline-flex;
        align-items: center;
        margin: .15rem;
        padding: .32rem .65rem;
        border: 1px solid #DCE7D5;
        border-radius: 2rem;
        background: #F4F8EF;
        color: #3B6B4A;
        font-size: .72rem;
        font-weight: 600;
    }

    /* ---------- Attachments ---------- */
    body.layout-app .request-modal__file {
        display: flex;
        align-items: center;
        padding: .75rem .85rem;
        border: 1px solid #E0E7D8;
        border-radius: .7rem;
        background: #FFFFFF;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    body.layout-app .request-modal__file + .request-modal__file {
        margin-top: .55rem;
    }

    body.layout-app .request-modal__file:hover {
        border-color: #B9CDB3;
        box-shadow: 0 6px 16px -10px rgba(31, 61, 43, .35);
        transform: translateY(-1px);
    }

    body.layout-app .request-modal__file-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 2.4rem;
        height: 2.4rem;
        margin-right: .8rem;
        border-radius: .55rem;
        background: #F1F5EC;
        color: #3B6B4A;
    }

    body.layout-app .request-modal__file-icon .material-icons {
        font-size: 1.15rem;
    }

    body.layout-app .request-modal__file-thumb {
        flex: 0 0 auto;
        width: 2.75rem;
        height: 2.75rem;
        margin-right: .8rem;
        border: 1px solid #DCE7D8;
        border-radius: .5rem;
        object-fit: cover;
    }

    body.layout-app .request-modal__file-name {
        min-width: 0;
        flex: 1 1 auto;
        color: #1C2E21;
        font-size: .82rem;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    body.layout-app .request-modal__file-meta {
        display: block;
        margin-top: .1rem;
        color: #93A494;
        font-size: .7rem;
        font-weight: 400;
    }

    body.layout-app .request-modal__empty {
        display: flex;
        align-items: center;
        padding: .85rem 1rem;
        border: 1px dashed #D5DFCE;
        border-radius: .7rem;
        background: #FAFBF7;
        color: #8CA08D;
        font-size: .78rem;
    }

    body.layout-app .request-modal__empty .material-icons {
        margin-right: .55rem;
        font-size: 1.05rem;
        color: #A9BCA3;
    }

    /* ---------- Update panel ---------- */
    body.layout-app .request-modal__panel {
        padding: 1.15rem 1.35rem;
        margin-bottom: 0;
        border: 1px solid #D9E5D0;
        border-radius: .85rem;
        background: linear-gradient(180deg, #F3F7ED 0%, #FAFBF8 100%);
    }

    body.layout-app .request-modal__panel .request-modal__section-title {
        color: #35543D;
    }

    body.layout-app .request-modal__panel .request-modal__section-title .material-icons {
        background: #E3EEDB;
    }

    /* ---------- Form controls ---------- */
    body.layout-app .request-modal .form-label,
    body.layout-app .request-modal .form-group > label {
        margin-bottom: .3rem;
        color: #6B8F71;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    body.layout-app .request-modal .form-control {
        height: calc(1.5em + .95rem + 2px);
        padding: .48rem .8rem;
        border: 1px solid #CBD8C3;
        border-radius: .5rem;
        background-color: #FFFFFF;
        color: #1C2E21;
        font-size: .83rem;
    }

    body.layout-app .request-modal .form-control:focus {
        border-color: #4F7D5C;
        box-shadow: 0 0 0 .2rem rgba(79, 125, 92, .16);
    }

    body.layout-app .request-modal textarea.form-control {
        height: auto;
    }

    body.layout-app .request-modal .form-text {
        color: #8FAE92;
        font-size: .72rem;
    }

    /* ---------- Footer ---------- */
    body.layout-app .request-modal .modal-footer {
        padding: 1rem 1.6rem;
        border-top: 1px solid #E3E9DB;
        background: #FFFDF8;
        gap: .55rem;
    }

    body.layout-app .request-modal .modal-footer form {
        display: flex;
        margin: 0;
    }

    body.layout-app .request-modal .modal-footer > .btn-secondary {
        margin-right: auto;
    }

    body.layout-app .request-modal__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: .55rem;
        margin-left: auto;
    }

    /* ---------- Buttons ---------- */
    body.layout-app .request-modal .btn {
        padding: .52rem 1.05rem;
        border-radius: .5rem;
        font-size: .81rem;
        font-weight: 600;
        letter-spacing: .01em;
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    body.layout-app .request-modal .btn .material-icons {
        margin-right: .35rem;
        font-size: 1rem;
        vertical-align: -.15rem;
    }

    body.layout-app .request-modal .btn-primary,
    body.layout-app .request-modal .btn-accent {
        border-color: #1F3D2B;
        background: #1F3D2B;
        color: #FFFFFF;
        box-shadow: 0 2px 8px -2px rgba(31, 61, 43, .45);
    }

    body.layout-app .request-modal .btn-primary:hover,
    body.layout-app .request-modal .btn-accent:hover {
        border-color: #2B5238;
        background: #2B5238;
        transform: translateY(-1px);
    }

    body.layout-app .request-modal .btn-secondary,
    body.layout-app .request-modal .btn-outline-secondary {
        border: 1px solid #D5DED0;
        background: #FFFFFF;
        color: #3F5645;
    }

    body.layout-app .request-modal .btn-secondary:hover,
    body.layout-app .request-modal .btn-outline-secondary:hover {
        border-color: #B9CDB3;
        background: #F1F5EC;
        color: #1F3D2B;
    }

    body.layout-app .request-modal .btn-success {
        border-color: #2F6B45;
        background: #2F6B45;
        color: #FFFFFF;
    }

    body.layout-app .request-modal .btn-info {
        border-color: #3F6F8C;
        background: #3F6F8C;
        color: #FFFFFF;
    }

    body.layout-app .request-modal .btn-outline-primary {
        border: 1px solid #CBD8C3;
        background: #FFFFFF;
        color: #2B5238;
    }

    body.layout-app .request-modal .btn-outline-primary:hover {
        border-color: #3B6B4A;
        background: #F1F5EC;
        color: #1F3D2B;
    }

    body.layout-app .request-modal .btn-outline-danger,
    body.layout-app .request-modal .btn-danger {
        border-radius: .5rem;
    }

    body.layout-app .request-modal .dropdown-item.text-danger {
        display: inline-flex;
        align-items: center;
        padding: .52rem 1.05rem;
        border: 1px solid #E7C4BE;
        border-radius: .5rem;
        background: #FFFFFF;
        color: #A8574A;
        font-size: .81rem;
        font-weight: 600;
    }

    body.layout-app .request-modal .dropdown-item.text-danger:hover {
        background: #FBEFED;
    }

    /* ---------- Small screens ---------- */
    @media (max-width: 767.98px) {
        body.layout-app .request-modal .modal-header {
            padding: 1.25rem 1.1rem 1.2rem;
        }

        body.layout-app .request-modal .modal-body {
            padding: 1.1rem 1.1rem 1.3rem;
        }

        body.layout-app .request-modal .modal-footer {
            padding: .9rem 1.1rem;
        }

        body.layout-app .request-modal__grid {
            grid-template-columns: 1fr;
            gap: .85rem;
        }

        body.layout-app .request-modal__actions {
            width: 100%;
            justify-content: stretch;
        }

        body.layout-app .request-modal__actions form,
        body.layout-app .request-modal__actions > .btn {
            flex: 1 1 auto;
        }

        body.layout-app .request-modal__actions form .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        body.layout-app .request-modal .btn,
        body.layout-app .request-modal__file {
            transition: none;
        }
    }
</style>
@endonce
