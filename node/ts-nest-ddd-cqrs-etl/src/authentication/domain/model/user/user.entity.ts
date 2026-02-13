import { AggregateRoot } from '@nestjs/cqrs';
import { Entity, Column, PrimaryColumn } from 'typeorm';
import UserWasRegistered from '../../event/user/user-was-registered';

// @Entity()
export class User extends AggregateRoot {
    @PrimaryColumn()
    id: string;

    @Column()
    firstName: string;

    @Column()
    lastName: string;

    @Column({ default: false })
    isActive: boolean;

    constructor(id: string) {
        super();
        this.id = id;
    }

    public updateFullname(firstName: string, lastName: string) {
        this.firstName = firstName;
        this.lastName = lastName;
        this.apply(new UserWasRegistered(this.id));
    }
}