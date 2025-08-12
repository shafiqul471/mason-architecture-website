    <section>
        <footer class="footer footer-horizontal footer-center bg-black text-base-content rounded p-10">
            <nav class="grid grid-flow-col gap-4 text-white">
                <a class="link link-hover">Email</a>
                <a class="link link-hover">Offices</a>
                <a class="link link-hover">Social</a>
                <a class="link link-hover">Legal</a>
            </nav>
            <nav>
                <div class="grid grid-flow-col gap-4 text-white">
                    @foreach ($sociallink as $link)
                        <a class="text-2xl" href="{{ $link->link }}" target="_blank">
                            <i class="{{ $link->icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </nav>
            <aside class="text-white">
                <p>{{ $siteSetting->copyright_text }} </p>
            </aside>
        </footer>
    </section>
