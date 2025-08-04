import { createRoot } from "react-dom/client";
import * as Components from "./app";

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-page]").forEach((el) => {
    const payload = JSON.parse(el.getAttribute("data-page") || "{}");

    const componentName = payload.component as keyof typeof Components;
    const props = payload.props;

    const Component = Components[componentName];

    if (Component && el.id) {
      const root = createRoot(el);
      root.render(<Component {...props} />);
    }
  });
});
