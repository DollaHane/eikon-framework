type Data = {
  title: string;
  description: string;
};

interface MainPageProps {
  data: Data[];
}

export default function MainPage({ data }: MainPageProps) {
  return (
    <div id="main-page" className="wrap">
      <h1>Welcome to the Eikon</h1>
      <p>A lightweight minimal framework for building WordPress plugins.</p>
      <table className="form-table">
        <thead>
          <tr>
            <th className="row-title">Title</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          {data.map((itm, index) => (
            <tr key={index}>
              <td>{itm.title}</td>
              <td>{itm.description}</td>
            </tr>
          ))}
        </tbody>
      </table>

      <button className="button button-primary" style={{marginTop: "2rem"}}>Learn more</button>
    </div>
  );
}
