import { registerBlockType } from "@wordpress/blocks";
registerBlockType("eikon/eikon-block", {
  title: "Eikon Block",
  icon: "database",
  category: "widgets",
  edit() {
    return (
      <div>
        <strong>Eikon Block</strong>
        <p>This is block type integration with Eikon</p>
      </div>
    );
  },
  save() {
    return null;
  },
});
