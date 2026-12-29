import React, { useEffect, useState } from "react";
import "./banners.css";

const banners = [
  {
    name: "Kit Café",
    src: "/assets/kit-cafe.webp",
    mobile: "/assets/kit-cafe-mobile.webp",
  },
  { name: "Kit Vinho", src: "/assets/kit-vinho.webp" },
];

export default function Banners() {
  const [active, select] = useState(0);
  const [paused, pause] = useState(false);
  useEffect(() => {
    const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
    if (paused) return;
    const timer = setInterval(() => {
      if (!document.hidden && !motion.matches)
        select((i) => (i + 1) % banners.length);
    }, 5000);
    return () => clearInterval(timer);
  }, [paused, active]);

  return (
    <div
      className="banners"
      onFocus={(event) => pause(event.target.matches(":focus-visible"))}
      onBlur={(event) => {
        if (!event.currentTarget.contains(event.relatedTarget)) pause(false);
      }}
    >
      <h1>
        <a
          href="#orcamento"
          aria-label={
            banners[active].name + " personalizado — solicitar orçamento"
          }
        >
          {banners.map(({ name, src, mobile }, i) => (
            <picture
              key={src}
              aria-hidden={active !== i}
              className={mobile ? "" : "banner-split"}
              style={mobile ? undefined : { "--art": "url(" + src + ")" }}
            >
              {mobile && (
                <source
                  media="(max-width: 767px)"
                  srcSet={mobile}
                  width="1080"
                  height="1350"
                />
              )}
              <img
                src={src}
                alt={name}
                width="1920"
                height="800"
                fetchPriority={i ? "low" : "high"}
              />
            </picture>
          ))}
        </a>
      </h1>
      <div className="banner-dots">
        {banners.map(({ name }, i) => (
          <button
            key={name}
            type="button"
            aria-label={"Mostrar " + name}
            aria-pressed={active === i}
            onClick={() => select(i)}
          />
        ))}
      </div>
    </div>
  );
}
