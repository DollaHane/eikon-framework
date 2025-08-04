import styles from './eikon-block.module.css'

<div className={styles.eikonCardContainer}>...</div>

import { Image } from 'lucide-react';

interface Data {
  title: string;
  description: string;
}

interface BlockProps {
  data: Data[];
}

export default function Block({ data }: BlockProps) {
  return (
    <div id="eikon-block" >
      <h1 className={styles.heading}>Available Listings</h1>
      <div className={styles.eikon_card_container}>
        {data.map((item, index) => (
          <div key={index} className={styles.eikon_card}>
            <div className={styles.eikon_card_image}>
              <Image className={styles.lucide_image}/>
            </div>
            <h2 className={styles.eikon_card_title}>{item.title}</h2>
            <p className={styles.eikon_card_description}>{item.description}</p>
            <button className="wp-element-button">Find out more..</button>
          </div>
        ))}
      </div>
    </div>
  );
}
